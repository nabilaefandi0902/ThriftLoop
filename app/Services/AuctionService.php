<?php

namespace App\Services;

use App\Models\Auction;
use App\Models\Bid;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Notifications\AuctionNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Semua aturan bisnis lelang ThriftLoop dikumpulkan di sini supaya
 * controller tetap tipis dan aturannya mudah dicek dengan SRS Bab 3.1.5.
 */
class AuctionService
{
    /** Bid pada 5 menit terakhir memperpanjang lelang 5 menit (anti-sniping). */
    public const ANTI_SNIPING_MINUTES = 5;

    /** Batas waktu pemenang membayar. */
    public const PAYMENT_HOURS = 24;

    public const MIN_START_PRICE = 10000;
    public const MIN_BID_INCREMENT = 1000;
    public const DURATION_DAYS = [1, 3, 5, 7];

    /** Jumlah strike yang membuat akun terkena sanksi, dan lama sanksinya. */
    public const STRIKE_LIMIT = 3;
    public const SUSPEND_DAYS = 30;

    /**
     * Seller membuka lelang untuk produk yang sudah lolos kurasi.
     */
    public function open(Product $product, User $seller, array $data): Auction
    {
        $this->ensureNotSuspended($seller, 'auction');

        return DB::transaction(function () use ($product, $seller, $data) {
            $product = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();

            if ((int) $product->seller_id !== (int) $seller->id) {
                $this->fail('Produk ini bukan milikmu.');
            }

            if ($product->status !== 'verified') {
                $this->fail('Lelang hanya bisa dibuka untuk produk yang sudah lolos kurasi dan belum terjual.');
            }

            if ($product->auctions()->where('status', 'running')->exists()) {
                $this->fail('Produk ini masih punya lelang yang sedang berjalan.');
            }

            $auction = $product->auctions()->create([
                'start_price' => $data['start_price'],
                'bid_increment' => $data['bid_increment'],
                'ends_at' => now()->addDays((int) $data['duration_days']),
                'status' => 'running',
            ]);

            $this->setProductStatus($product, 'bidding');

            return $auction;
        });
    }

    /**
     * Buyer memasang bid.
     * Data lelang dikunci (lockForUpdate) supaya kalau ada dua bid masuk bersamaan,
     * bid kedua baru diproses setelah bid pertama selesai dan dicek ulang
     * terhadap bid tertinggi yang terbaru.
     */
    public function placeBid(Auction $auction, User $buyer, float $amount): Bid
    {
        $this->ensureNotSuspended($buyer, 'amount');

        return DB::transaction(function () use ($auction, $buyer, $amount) {
            $auction = Auction::with('product.seller')->whereKey($auction->id)->lockForUpdate()->firstOrFail();

            if (! $auction->isRunning()) {
                $this->fail('Lelang sudah berakhir.', 'amount');
            }

            if ((int) $auction->product->seller_id === (int) $buyer->id) {
                $this->fail('Kamu tidak bisa menawar produkmu sendiri.', 'amount');
            }

            if ((int) $auction->highest_bidder_id === (int) $buyer->id) {
                $this->fail('Kamu sudah memegang bid tertinggi. Tunggu sampai ada yang menyalip.', 'amount');
            }

            $minimum = $auction->minimumNextBid();

            if ($amount < $minimum) {
                $this->fail('Bid minimal saat ini '.$this->rupiah($minimum).'.', 'amount');
            }

            $previousBidderId = $auction->highest_bidder_id;

            $bid = $auction->bids()->create([
                'buyer_id' => $buyer->id,
                'amount' => $amount,
            ]);

            $auction->current_price = $amount;
            $auction->highest_bidder_id = $buyer->id;

            // Anti-sniping: bid di menit-menit terakhir memberi kesempatan bidder lain membalas.
            if ($auction->ends_at->lte(now()->addMinutes(self::ANTI_SNIPING_MINUTES))) {
                $auction->ends_at = $auction->ends_at->copy()->addMinutes(self::ANTI_SNIPING_MINUTES);
            }

            $auction->save();

            $title = $auction->product->title;
            $link = route('auctions.show', $auction);

            if ($previousBidderId !== null) {
                $this->notify($previousBidderId, 'Bid kamu di "'.$title.'" tersalip. Bid tertinggi sekarang '.$this->rupiah($amount).'.', $link);
            }

            $this->notify($auction->product->seller_id, 'Ada bid baru '.$this->rupiah($amount).' untuk "'.$title.'".', $link);

            return $bid;
        });
    }

    /**
     * Seller membatalkan lelang. Hanya boleh selama belum ada bid.
     */
    public function cancel(Auction $auction, User $seller): void
    {
        DB::transaction(function () use ($auction, $seller) {
            $auction = Auction::with('product')->whereKey($auction->id)->lockForUpdate()->firstOrFail();

            $this->ensureOwner($auction, $seller);

            if ($auction->status !== 'running') {
                $this->fail('Lelang ini sudah tidak berjalan.');
            }

            if ($auction->highest_bidder_id !== null) {
                $this->fail('Lelang tidak bisa dibatalkan karena sudah ada bid. Gunakan "Terima Bid Sekarang" jika ingin menutup lebih awal.');
            }

            $auction->update([
                'status' => 'cancelled',
                'closed_by' => 'seller',
                'closed_at' => now(),
            ]);

            $this->setProductStatus($auction->product, 'verified');
        });
    }

    /**
     * Fitur "Terima Bid Sekarang": seller menutup lelang lebih awal.
     * Yang menang selalu bid tertinggi saat itu, seller tidak bisa memilih bid tertentu.
     */
    public function acceptNow(Auction $auction, User $seller): Order
    {
        return DB::transaction(function () use ($auction, $seller) {
            $auction = Auction::with('product')->whereKey($auction->id)->lockForUpdate()->firstOrFail();

            $this->ensureOwner($auction, $seller);

            if ($auction->status !== 'running') {
                $this->fail('Lelang ini sudah ditutup.');
            }

            if ($auction->highest_bidder_id === null) {
                $this->fail('Belum ada bid yang bisa diterima.');
            }

            return $this->closeWithWinner($auction, 'seller');
        });
    }

    /**
     * Menjalankan semua proses yang jatuh tempo: menutup lelang yang habis waktunya
     * dan memproses order yang tidak dibayar. Dipanggil scheduler setiap menit,
     * dan juga setiap kali halaman lelang/pesanan dibuka supaya data selalu terbaru
     * walaupun scheduler sedang tidak berjalan.
     */
    public function settleDue(): array
    {
        return [
            'closed' => $this->closeExpiredAuctions(),
            'expired' => $this->expireUnpaidOrders(),
        ];
    }

    /**
     * Menutup semua lelang yang waktunya sudah habis.
     * Mengembalikan jumlah lelang yang ditutup.
     */
    public function closeExpiredAuctions(): int
    {
        $ids = Auction::where('status', 'running')
            ->where('ends_at', '<=', now())
            ->pluck('id');

        $closed = 0;

        foreach ($ids as $id) {
            $closed += DB::transaction(function () use ($id) {
                $auction = Auction::with('product')->whereKey($id)->lockForUpdate()->first();

                // Bisa saja sudah ditutup seller atau proses lain sesaat sebelumnya.
                if (! $auction || $auction->status !== 'running' || $auction->ends_at->isFuture()) {
                    return 0;
                }

                if ($auction->highest_bidder_id === null) {
                    $auction->update([
                        'status' => 'no_winner',
                        'closed_by' => 'system',
                        'closed_at' => now(),
                    ]);
                    $this->setProductStatus($auction->product, 'verified');

                    $this->notify(
                        $auction->product->seller_id,
                        'Lelang "'.$auction->product->title.'" berakhir tanpa bid. Produk kembali tersedia dan bisa dilelang ulang.',
                        route('seller.auctions.index')
                    );
                } else {
                    $this->closeWithWinner($auction, 'system');
                }

                return 1;
            });
        }

        return $closed;
    }

    /**
     * Order lelang yang lewat batas bayar dibatalkan, pemenang mendapat 1 strike,
     * lalu barang ditawarkan ke bidder tertinggi berikutnya (runner-up).
     * Mengembalikan jumlah order yang dibatalkan.
     */
    public function expireUnpaidOrders(): int
    {
        $ids = Order::whereNotNull('auction_id')
            ->where('payment_status', 'pending')
            ->where('payment_deadline', '<=', now())
            ->pluck('id');

        $expired = 0;

        foreach ($ids as $id) {
            $expired += DB::transaction(function () use ($id) {
                $order = Order::whereKey($id)->lockForUpdate()->first();

                if (! $order || $order->payment_status !== 'pending' || $order->payment_deadline->isFuture()) {
                    return 0;
                }

                $order->update(['payment_status' => 'failed']);

                $auction = Auction::with('product')->whereKey($order->auction_id)->lockForUpdate()->firstOrFail();
                $title = $auction->product->title;

                $this->giveStrike($order->buyer_id, $title);

                // Pembeli yang sudah pernah gagal bayar di lelang ini tidak ditawari lagi,
                // begitu juga akun yang sedang terkena sanksi.
                $failedBuyerIds = $auction->orders()
                    ->where('payment_status', 'failed')
                    ->pluck('buyer_id');

                $suspendedIds = User::whereNotNull('suspended_until')
                    ->where('suspended_until', '>', now())
                    ->pluck('id');

                $runnerUp = $auction->bids()
                    ->whereNotIn('buyer_id', $failedBuyerIds)
                    ->whereNotIn('buyer_id', $suspendedIds)
                    ->orderByDesc('amount')
                    ->orderBy('created_at')
                    ->first();

                if ($runnerUp) {
                    $auction->update(['winner_id' => $runnerUp->buyer_id]);

                    Order::create([
                        'buyer_id' => $runnerUp->buyer_id,
                        'product_id' => $auction->product_id,
                        'auction_id' => $auction->id,
                        'final_price' => $runnerUp->amount,
                        'payment_status' => 'pending',
                        'payment_deadline' => now()->addHours(self::PAYMENT_HOURS),
                    ]);

                    $this->notify(
                        $runnerUp->buyer_id,
                        'Pemenang lelang "'.$title.'" tidak membayar. Barang ditawarkan ke kamu seharga '.$this->rupiah($runnerUp->amount).'. Bayar dalam '.self::PAYMENT_HOURS.' jam.',
                        route('buyer.orders.index')
                    );

                    $this->notify(
                        $auction->product->seller_id,
                        'Pemenang lelang "'.$title.'" tidak membayar. Barang ditawarkan ke penawar berikutnya seharga '.$this->rupiah($runnerUp->amount).'.',
                        route('seller.auctions.index')
                    );
                } else {
                    $auction->update(['winner_id' => null]);
                    $this->setProductStatus($auction->product, 'verified');

                    $this->notify(
                        $auction->product->seller_id,
                        'Tidak ada pembeli yang membayar "'.$title.'". Produk kembali tersedia dan bisa dilelang ulang.',
                        route('seller.auctions.index')
                    );
                }

                return 1;
            });
        }

        return $expired;
    }

    /**
     * Simulasi pembayaran (sementara, sebelum integrasi payment gateway).
     */
    public function markPaid(Order $order, User $buyer): void
    {
        // Proses dulu order yang sudah lewat batas, supaya status yang dicek selalu terbaru.
        $this->expireUnpaidOrders();

        DB::transaction(function () use ($order, $buyer) {
            $order = Order::with('product')->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ((int) $order->buyer_id !== (int) $buyer->id) {
                abort(403, 'Pesanan ini bukan milikmu.');
            }

            if ($order->payment_status !== 'pending') {
                $this->fail($order->payment_status === 'paid'
                    ? 'Pesanan ini sudah dibayar.'
                    : 'Pesanan ini dibatalkan karena melewati batas waktu pembayaran.');
            }

            if ($order->payment_deadline && $order->payment_deadline->isPast()) {
                $this->fail('Batas waktu pembayaran sudah lewat.');
            }

            $order->update(['payment_status' => 'paid']);
            $this->setProductStatus($order->product, 'sold');

            $this->notify(
                $order->product->seller_id,
                'Pesanan "'.$order->product->title.'" sudah dibayar pembeli seharga '.$this->rupiah($order->final_price).'.',
                route('seller.auctions.index')
            );
        });
    }

    /**
     * Mengecek apakah akun sedang terkena sanksi strike.
     */
    public function isSuspended(User $user): bool
    {
        $until = $user->fresh()?->suspended_until;

        return $until !== null && Carbon::parse($until)->isFuture();
    }

    /**
     * Menutup lelang dengan pemenang = pemegang bid tertinggi, lalu membuat order.
     * Dipakai bersama oleh scheduler (closed_by = system) dan seller (closed_by = seller).
     * Harus dipanggil di dalam transaksi dengan data lelang yang sudah dikunci.
     */
    private function closeWithWinner(Auction $auction, string $closedBy): Order
    {
        $auction->update([
            'status' => 'finished',
            'winner_id' => $auction->highest_bidder_id,
            'closed_by' => $closedBy,
            'closed_at' => now(),
        ]);

        $this->setProductStatus($auction->product, 'awaiting_payment');

        $order = Order::create([
            'buyer_id' => $auction->highest_bidder_id,
            'product_id' => $auction->product_id,
            'auction_id' => $auction->id,
            'final_price' => $auction->current_price,
            'payment_status' => 'pending',
            'payment_deadline' => now()->addHours(self::PAYMENT_HOURS),
        ]);

        $title = $auction->product->title;

        $this->notify(
            $auction->highest_bidder_id,
            'Selamat, kamu memenangkan lelang "'.$title.'" seharga '.$this->rupiah($auction->current_price).'. Bayar dalam '.self::PAYMENT_HOURS.' jam.',
            route('buyer.orders.index')
        );

        $this->notify(
            $auction->product->seller_id,
            'Lelang "'.$title.'" selesai dengan bid tertinggi '.$this->rupiah($auction->current_price).'. Menunggu pembayaran pembeli.',
            route('seller.auctions.index')
        );

        return $order;
    }

    /**
     * Memberi 1 strike. Jika sudah mencapai batas, akun tidak bisa ikut atau membuka lelang selama 30 hari
     * dan hitungan strike dimulai lagi dari nol setelah sanksi dijatuhkan.
     */
    private function giveStrike(int $userId, string $productTitle): void
    {
        $user = User::whereKey($userId)->lockForUpdate()->first();

        if (! $user) {
            return;
        }

        $strikes = (int) $user->strike_count + 1;

        if ($strikes >= self::STRIKE_LIMIT) {
            $until = now()->addDays(self::SUSPEND_DAYS);
            $user->forceFill(['strike_count' => 0, 'suspended_until' => $until])->save();

            $this->notify(
                $user->id,
                'Kamu tidak membayar "'.$productTitle.'" dan sudah mencapai '.self::STRIKE_LIMIT.' strike. Akunmu tidak bisa ikut atau membuka lelang sampai '.$until->format('d M Y H:i').'.',
                route('auctions.index')
            );

            return;
        }

        $user->forceFill(['strike_count' => $strikes])->save();

        $this->notify(
            $user->id,
            'Pesanan "'.$productTitle.'" dibatalkan karena tidak dibayar dalam '.self::PAYMENT_HOURS.' jam. Kamu mendapat 1 strike ('.$strikes.'/'.self::STRIKE_LIMIT.').',
            route('buyer.orders.index')
        );
    }

    private function ensureNotSuspended(User $user, string $field): void
    {
        if ($this->isSuspended($user)) {
            $until = Carbon::parse($user->fresh()->suspended_until)->format('d M Y H:i');
            $this->fail('Akunmu sedang terkena sanksi karena '.self::STRIKE_LIMIT.' kali tidak membayar lelang. Kamu bisa ikut lelang lagi setelah '.$until.'.', $field);
        }
    }

    private function ensureOwner(Auction $auction, User $seller): void
    {
        if ((int) $auction->product->seller_id !== (int) $seller->id) {
            abort(403, 'Lelang ini bukan milikmu.');
        }
    }

    private function setProductStatus(Product $product, string $status): void
    {
        // status sengaja tidak dimasukkan ke $fillable Product,
        // jadi diubah lewat forceFill supaya tidak bisa diisi dari form.
        $product->forceFill(['status' => $status])->save();
    }

    private function notify(?int $userId, string $message, ?string $url = null): void
    {
        if ($userId === null) {
            return;
        }

        User::find($userId)?->notify(new AuctionNotification($message, $url));
    }

    private function rupiah(float|int|string|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }

    /**
     * @throws ValidationException
     */
    private function fail(string $message, string $field = 'auction'): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
