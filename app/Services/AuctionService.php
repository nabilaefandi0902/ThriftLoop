<?php

namespace App\Services;

use App\Models\Auction;
use App\Models\Bid;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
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

    /**
     * Seller membuka lelang untuk produk yang sudah lolos kurasi.
     */
    public function open(Product $product, User $seller, array $data): Auction
    {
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
        return DB::transaction(function () use ($auction, $buyer, $amount) {
            $auction = Auction::with('product')->whereKey($auction->id)->lockForUpdate()->firstOrFail();

            if (! $auction->isRunning()) {
                $this->fail('Lelang sudah berakhir.', 'amount');
            }

            if ((int) $auction->product->seller_id === (int) $buyer->id) {
                $this->fail('Kamu tidak bisa menawar produkmu sendiri.', 'amount');
            }

            $minimum = $auction->minimumNextBid();

            if ($amount < $minimum) {
                $this->fail('Bid minimal saat ini Rp '.number_format($minimum, 0, ',', '.').'.', 'amount');
            }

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
     * Dipanggil scheduler setiap menit: menutup semua lelang yang waktunya sudah habis.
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
                } else {
                    $this->closeWithWinner($auction, 'system');
                }

                return 1;
            });
        }

        return $closed;
    }

    /**
     * Dipanggil scheduler setiap menit: order lelang yang lewat batas bayar dibatalkan,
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

                // Pembeli yang sudah pernah gagal bayar di lelang ini tidak ditawari lagi.
                $failedBuyerIds = $auction->orders()
                    ->where('payment_status', 'failed')
                    ->pluck('buyer_id');

                $runnerUp = $auction->bids()
                    ->whereNotIn('buyer_id', $failedBuyerIds)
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
                } else {
                    $auction->update(['winner_id' => null]);
                    $this->setProductStatus($auction->product, 'verified');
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
        DB::transaction(function () use ($order, $buyer) {
            $order = Order::with('product')->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ((int) $order->buyer_id !== (int) $buyer->id) {
                abort(403, 'Pesanan ini bukan milikmu.');
            }

            if ($order->payment_status !== 'pending') {
                $this->fail('Pesanan ini sudah tidak menunggu pembayaran.');
            }

            if ($order->payment_deadline && $order->payment_deadline->isPast()) {
                $this->fail('Batas waktu pembayaran sudah lewat.');
            }

            $order->update(['payment_status' => 'paid']);
            $this->setProductStatus($order->product, 'sold');
        });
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

        return Order::create([
            'buyer_id' => $auction->highest_bidder_id,
            'product_id' => $auction->product_id,
            'auction_id' => $auction->id,
            'final_price' => $auction->current_price,
            'payment_status' => 'pending',
            'payment_deadline' => now()->addHours(self::PAYMENT_HOURS),
        ]);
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

    /**
     * @throws ValidationException
     */
    private function fail(string $message, string $field = 'auction'): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
