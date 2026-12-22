<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use App\Notifications\AuctionNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Pembayaran hasil lelang dengan model transfer langsung (seperti Carousell):
 * 1. Seller mengisi rekening sekali di halaman Rekening Saya.
 * 2. Pemenang lelang mentransfer ke rekening seller lalu mengunggah bukti transfer.
 * 3. Seller mengecek bukti, lalu mengonfirmasi (barang terjual) atau menolak (buyer unggah ulang).
 * Bukti harus diunggah sebelum batas bayar 24 jam, kalau tidak order dibatalkan (lihat AuctionService).
 */
class PaymentService
{
    /** Waktu minimal yang diberikan ke buyer untuk unggah ulang setelah bukti ditolak. */
    public const REUPLOAD_HOURS = 6;

    public function __construct(private AuctionService $auctions)
    {
    }

    /**
     * Seller menyimpan rekening tujuan transfer.
     */
    public function saveBankAccount(User $seller, array $data): void
    {
        $seller->forceFill([
            'bank_name' => $data['bank_name'],
            'bank_account_number' => $data['bank_account_number'],
            'bank_account_name' => $data['bank_account_name'],
        ])->save();
    }

    public function hasBankAccount(?User $user): bool
    {
        return $user !== null
            && filled($user->bank_name)
            && filled($user->bank_account_number)
            && filled($user->bank_account_name);
    }

    /**
     * Buyer mengunggah bukti transfer.
     */
    public function submitProof(Order $order, User $buyer, UploadedFile $proof): void
    {
        // Proses dulu order yang sudah lewat batas, supaya status yang dicek selalu terbaru.
        $this->auctions->settleDue();

        $path = $proof->store('payment-proofs', 'public');

        DB::transaction(function () use ($order, $buyer, $path) {
            $order = Order::with('product.seller')->whereKey($order->id)->lockForUpdate()->firstOrFail();

            $this->ensureBuyer($order, $buyer);
            $this->ensurePending($order);

            if ($order->proof_submitted_at !== null) {
                $this->fail('Bukti transfer sudah dikirim dan sedang dicek seller.', 'proof');
            }

            if ($order->payment_deadline && $order->payment_deadline->isPast()) {
                $this->fail('Batas waktu pembayaran sudah lewat.', 'proof');
            }

            if (! $this->hasBankAccount($order->product->seller)) {
                $this->fail('Seller belum mengisi rekening tujuan transfer.', 'proof');
            }

            $order->update([
                'payment_proof' => $path,
                'proof_submitted_at' => now(),
                'proof_rejection_note' => null,
            ]);

            $this->notify(
                $order->product->seller_id,
                'Buyer sudah mengunggah bukti transfer untuk "'.$order->product->title.'" sebesar '.$this->rupiah($order->final_price).'. Cek rekeningmu lalu konfirmasi.',
                route('seller.orders.index')
            );
        });
    }

    /**
     * Seller mengonfirmasi dana sudah masuk ke rekeningnya. Barang menjadi terjual.
     */
    public function confirm(Order $order, User $seller): void
    {
        DB::transaction(function () use ($order, $seller) {
            $order = Order::with('product')->whereKey($order->id)->lockForUpdate()->firstOrFail();

            $this->ensureSeller($order, $seller);
            $this->ensurePending($order);

            if ($order->proof_submitted_at === null) {
                $this->fail('Buyer belum mengunggah bukti transfer.', 'order');
            }

            $order->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);

            $order->product->forceFill(['status' => 'sold'])->save();

            $this->notify(
                $order->buyer_id,
                'Pembayaranmu untuk "'.$order->product->title.'" sudah dikonfirmasi seller. Terima kasih!',
                route('buyer.orders.index')
            );
        });
    }

    /**
     * Seller menolak bukti transfer (misalnya dana belum masuk atau bukti tidak jelas).
     * Buyer bisa mengunggah ulang. Kalau sisa waktunya tinggal sedikit, buyer diberi minimal 6 jam.
     */
    public function reject(Order $order, User $seller, string $note): void
    {
        DB::transaction(function () use ($order, $seller, $note) {
            $order = Order::with('product')->whereKey($order->id)->lockForUpdate()->firstOrFail();

            $this->ensureSeller($order, $seller);
            $this->ensurePending($order);

            if ($order->proof_submitted_at === null) {
                $this->fail('Tidak ada bukti transfer yang bisa ditolak.', 'order');
            }

            $minimumDeadline = now()->addHours(self::REUPLOAD_HOURS);
            $deadline = $order->payment_deadline && $order->payment_deadline->gt($minimumDeadline)
                ? $order->payment_deadline
                : $minimumDeadline;

            $order->update([
                'proof_submitted_at' => null,
                'proof_rejection_note' => $note,
                'payment_deadline' => $deadline,
            ]);

            $this->notify(
                $order->buyer_id,
                'Bukti transfer untuk "'.$order->product->title.'" ditolak seller: '.$note.'. Unggah ulang sebelum '.$deadline->format('d M Y H:i').'.',
                route('buyer.orders.checkout', $order)
            );
        });
    }

    private function ensureBuyer(Order $order, User $buyer): void
    {
        if ((int) $order->buyer_id !== (int) $buyer->id) {
            abort(403, 'Pesanan ini bukan milikmu.');
        }
    }

    private function ensureSeller(Order $order, User $seller): void
    {
        if ((int) $order->product->seller_id !== (int) $seller->id) {
            abort(403, 'Pesanan ini bukan untuk produkmu.');
        }
    }

    private function ensurePending(Order $order): void
    {
        if ($order->payment_status === 'paid') {
            $this->fail('Pesanan ini sudah dibayar.', 'order');
        }

        if ($order->payment_status !== 'pending') {
            $this->fail('Pesanan ini dibatalkan karena melewati batas waktu pembayaran.', 'order');
        }
    }

    private function notify(?int $userId, string $message, ?string $url = null): void
    {
        if ($userId !== null) {
            User::find($userId)?->notify(new AuctionNotification($message, $url));
        }
    }

    private function rupiah(float|int|string|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }

    /**
     * @throws ValidationException
     */
    private function fail(string $message, string $field): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
