<?php

namespace Tests\Feature;

use App\Models\Auction;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\AuctionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

/**
 * Pengujian fitur lelang dari seller membuka lelang sampai barang terjual,
 * termasuk anti-sniping, penutupan otomatis, runner-up, strike, dan notifikasi.
 * Jalankan dengan: php artisan test --filter=AuctionFlowTest
 */
class AuctionFlowTest extends TestCase
{
    use RefreshDatabase;

    private AuctionService $service;
    private User $seller;
    private User $buyer1;
    private User $buyer2;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(AuctionService::class);
        $this->seller = $this->user('seller', 'Seller Demo');
        $this->buyer1 = $this->user('buyer', 'Nizar Satrio Indarto');
        $this->buyer2 = $this->user('buyer', 'Buyer Kedua');

        $this->product = Product::create([
            'seller_id' => $this->seller->id,
            'title' => 'Kemeja Flanel Uniqlo',
            'description' => 'Kemeja flanel bekas kondisi baik.',
            'base_price' => 80000,
            'min_price' => 80000,
            'condition_percentage' => 88,
            'size_detail' => 'M',
        ]);
        $this->product->forceFill(['status' => 'verified'])->save();
    }

    private function user(string $role, string $name): User
    {
        return User::create([
            'name' => $name,
            'email' => strtolower(str_replace(' ', '', $name)).rand(1, 99999).'@thriftloop.test',
            'password' => bcrypt('password'),
            'role' => $role,
        ]);
    }

    private function openAuction(array $data = []): Auction
    {
        return $this->service->open($this->product, $this->seller, $data + [
            'start_price' => 80000,
            'bid_increment' => 5000,
            'duration_days' => 1,
        ]);
    }

    private function expectRejected(callable $action, string $message): void
    {
        try {
            $action();
            $this->fail('Seharusnya ditolak: '.$message);
        } catch (ValidationException $e) {
            $this->assertStringContainsString($message, collect($e->errors())->flatten()->first());
        }
    }

    public function test_seller_hanya_bisa_membuka_lelang_untuk_produk_terverifikasi(): void
    {
        $this->product->forceFill(['status' => 'pending_curation'])->save();

        $this->expectRejected(fn () => $this->openAuction(), 'sudah lolos kurasi');
    }

    public function test_membuka_lelang_mengubah_status_produk_menjadi_bidding(): void
    {
        $auction = $this->openAuction();

        $this->assertSame('running', $auction->status);
        $this->assertSame('bidding', $this->product->fresh()->status);
    }

    public function test_bid_pertama_minimal_harga_awal_dan_berikutnya_ditambah_kelipatan(): void
    {
        $auction = $this->openAuction();

        $this->expectRejected(fn () => $this->service->placeBid($auction, $this->buyer1, 75000), 'Bid minimal');

        $this->service->placeBid($auction, $this->buyer1, 80000);
        $this->expectRejected(fn () => $this->service->placeBid($auction, $this->buyer2, 84000), 'Rp 85.000');

        $this->service->placeBid($auction, $this->buyer2, 85000);
        $this->assertEquals(85000, $auction->fresh()->current_price);
        $this->assertSame($this->buyer2->id, $auction->fresh()->highest_bidder_id);
    }

    public function test_seller_tidak_bisa_menawar_produknya_sendiri(): void
    {
        $auction = $this->openAuction();

        $this->expectRejected(fn () => $this->service->placeBid($auction, $this->seller, 80000), 'produkmu sendiri');
    }

    public function test_pemegang_bid_tertinggi_tidak_bisa_menyalip_dirinya_sendiri(): void
    {
        $auction = $this->openAuction();
        $this->service->placeBid($auction, $this->buyer1, 80000);

        $this->expectRejected(fn () => $this->service->placeBid($auction, $this->buyer1, 85000), 'sudah memegang bid tertinggi');
    }

    public function test_anti_sniping_memperpanjang_lelang_5_menit(): void
    {
        $auction = $this->openAuction();
        $endsAt = now()->addMinutes(2);
        $auction->forceFill(['ends_at' => $endsAt])->save();

        $this->service->placeBid($auction, $this->buyer1, 80000);

        $this->assertEquals(
            $endsAt->copy()->addMinutes(5)->timestamp,
            $auction->fresh()->ends_at->timestamp
        );
    }

    public function test_bid_jauh_sebelum_waktu_habis_tidak_memperpanjang_lelang(): void
    {
        $auction = $this->openAuction();
        $endsAt = $auction->ends_at->copy();

        $this->service->placeBid($auction, $this->buyer1, 80000);

        $this->assertEquals($endsAt->timestamp, $auction->fresh()->ends_at->timestamp);
    }

    public function test_bid_ditolak_setelah_lelang_berakhir(): void
    {
        $auction = $this->openAuction();
        $auction->forceFill(['ends_at' => now()->subMinute()])->save();

        $this->expectRejected(fn () => $this->service->placeBid($auction, $this->buyer1, 80000), 'sudah berakhir');
    }

    public function test_seller_bisa_membatalkan_lelang_hanya_sebelum_ada_bid(): void
    {
        $auction = $this->openAuction();
        $this->service->placeBid($auction, $this->buyer1, 80000);

        $this->expectRejected(fn () => $this->service->cancel($auction, $this->seller), 'tidak bisa dibatalkan');

        $other = Product::create($this->product->only(['seller_id', 'title', 'description', 'base_price', 'min_price', 'condition_percentage', 'size_detail']));
        $other->forceFill(['status' => 'verified'])->save();
        $empty = $this->service->open($other, $this->seller, ['start_price' => 50000, 'bid_increment' => 1000, 'duration_days' => 3]);

        $this->service->cancel($empty, $this->seller);
        $this->assertSame('cancelled', $empty->fresh()->status);
        $this->assertSame('verified', $other->fresh()->status);
    }

    public function test_terima_bid_sekarang_memenangkan_bid_tertinggi(): void
    {
        $auction = $this->openAuction();
        $this->service->placeBid($auction, $this->buyer1, 80000);
        $this->service->placeBid($auction, $this->buyer2, 90000);

        $order = $this->service->acceptNow($auction, $this->seller);

        $this->assertSame($this->buyer2->id, $order->buyer_id);
        $this->assertEquals(90000, $order->final_price);
        $this->assertSame('seller', $auction->fresh()->closed_by);
        $this->assertSame('awaiting_payment', $this->product->fresh()->status);
    }

    public function test_lelang_habis_ditutup_otomatis_dan_pemenang_dibuatkan_pesanan(): void
    {
        $auction = $this->openAuction();
        $this->service->placeBid($auction, $this->buyer1, 80000);
        $this->service->placeBid($auction, $this->buyer2, 85000);
        $auction->forceFill(['ends_at' => now()->subMinute()])->save();

        $result = $this->service->settleDue();

        $this->assertSame(1, $result['closed']);
        $this->assertSame('finished', $auction->fresh()->status);
        $this->assertSame('system', $auction->fresh()->closed_by);
        $this->assertSame($this->buyer2->id, $auction->fresh()->winner_id);
        $this->assertSame(1, Order::where('buyer_id', $this->buyer2->id)->where('payment_status', 'pending')->count());
    }

    public function test_lelang_tanpa_bid_berakhir_dan_produk_kembali_tersedia(): void
    {
        $auction = $this->openAuction();
        $auction->forceFill(['ends_at' => now()->subMinute()])->save();

        $this->service->settleDue();

        $this->assertSame('no_winner', $auction->fresh()->status);
        $this->assertSame('verified', $this->product->fresh()->status);
    }

    public function test_pemenang_tidak_bayar_mendapat_strike_dan_barang_ditawarkan_ke_runner_up(): void
    {
        $auction = $this->openAuction();
        $this->service->placeBid($auction, $this->buyer1, 80000);
        $this->service->placeBid($auction, $this->buyer2, 85000);
        $order = $this->service->acceptNow($auction, $this->seller);

        $order->forceFill(['payment_deadline' => now()->subMinute()])->save();
        $result = $this->service->settleDue();

        $this->assertSame(1, $result['expired']);
        $this->assertSame('failed', $order->fresh()->payment_status);
        $this->assertSame(1, $this->buyer2->fresh()->strike_count);

        $runnerUpOrder = Order::where('buyer_id', $this->buyer1->id)->first();
        $this->assertNotNull($runnerUpOrder);
        $this->assertEquals(80000, $runnerUpOrder->final_price);
        $this->assertSame('pending', $runnerUpOrder->payment_status);
        $this->assertSame($this->buyer1->id, $auction->fresh()->winner_id);
    }

    public function test_jika_runner_up_juga_tidak_bayar_produk_kembali_tersedia(): void
    {
        $auction = $this->openAuction();
        $this->service->placeBid($auction, $this->buyer1, 80000);
        $this->service->placeBid($auction, $this->buyer2, 85000);
        $this->service->acceptNow($auction, $this->seller);

        Order::query()->update(['payment_deadline' => now()->subMinute()]);
        $this->service->settleDue();
        Order::where('payment_status', 'pending')->update(['payment_deadline' => now()->subMinute()]);
        $this->service->settleDue();

        $this->assertSame(0, Order::where('payment_status', 'pending')->count());
        $this->assertSame('verified', $this->product->fresh()->status);
        $this->assertNull($auction->fresh()->winner_id);
    }

    public function test_pembayaran_tepat_waktu_membuat_produk_terjual(): void
    {
        $auction = $this->openAuction();
        $this->service->placeBid($auction, $this->buyer1, 80000);
        $order = $this->service->acceptNow($auction, $this->seller);

        $this->service->markPaid($order, $this->buyer1);

        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame('sold', $this->product->fresh()->status);
    }

    public function test_pembayaran_lewat_batas_waktu_ditolak(): void
    {
        $auction = $this->openAuction();
        $this->service->placeBid($auction, $this->buyer1, 80000);
        $order = $this->service->acceptNow($auction, $this->seller);
        $order->forceFill(['payment_deadline' => now()->subMinute()])->save();

        $this->expectRejected(fn () => $this->service->markPaid($order, $this->buyer1), 'melewati batas waktu');
    }

    public function test_tiga_strike_membuat_akun_tidak_bisa_ikut_lelang_selama_30_hari(): void
    {
        $this->buyer1->forceFill(['strike_count' => 2])->save();

        $auction = $this->openAuction();
        $this->service->placeBid($auction, $this->buyer1, 80000);
        $order = $this->service->acceptNow($auction, $this->seller);
        $order->forceFill(['payment_deadline' => now()->subMinute()])->save();
        $this->service->settleDue();

        $this->assertTrue($this->service->isSuspended($this->buyer1));

        $other = Product::create($this->product->only(['seller_id', 'title', 'description', 'base_price', 'min_price', 'condition_percentage', 'size_detail']));
        $other->forceFill(['status' => 'verified'])->save();
        $next = $this->service->open($other, $this->seller, ['start_price' => 50000, 'bid_increment' => 1000, 'duration_days' => 3]);

        $this->expectRejected(fn () => $this->service->placeBid($next, $this->buyer1, 50000), 'terkena sanksi');
    }

    public function test_notifikasi_dikirim_ke_bidder_yang_tersalip_dan_ke_seller(): void
    {
        $auction = $this->openAuction();
        $this->service->placeBid($auction, $this->buyer1, 80000);
        $this->service->placeBid($auction, $this->buyer2, 85000);

        $outbid = $this->buyer1->notifications()->get()->pluck('data.message')->implode(' | ');
        $this->assertStringContainsString('tersalip', $outbid);
        $this->assertSame(2, $this->seller->notifications()->count());
    }

    public function test_halaman_lelang_memperbarui_status_walau_scheduler_mati(): void
    {
        $auction = $this->openAuction();
        $this->service->placeBid($auction, $this->buyer1, 80000);
        $auction->forceFill(['ends_at' => now()->subMinute()])->save();

        $this->actingAs($this->buyer1)
            ->getJson(route('auctions.status', $auction))
            ->assertOk()
            ->assertJsonPath('status', 'finished');
    }

    public function test_halaman_notifikasi_bisa_dibuka(): void
    {
        $auction = $this->openAuction();
        $this->service->placeBid($auction, $this->buyer1, 80000);
        $this->service->placeBid($auction, $this->buyer2, 85000);

        $this->actingAs($this->buyer1)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('tersalip');
    }
}
