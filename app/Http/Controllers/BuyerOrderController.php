<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\AuctionService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Pesanan milik Buyer, termasuk order hasil memenangkan lelang
 * dan proses pembayaran (transfer ke rekening seller + unggah bukti).
 */
class BuyerOrderController extends Controller
{
    public function __construct(
        private AuctionService $auctions,
        private PaymentService $payments,
    ) {
    }

    // Menampilkan daftar pesanan milik Buyer
    public function index()
    {
        // Proses dulu order yang lewat batas bayar, supaya status pesanan selalu terbaru.
        $this->auctions->settleDue();

        $orders = Order::with('product')
            ->where('buyer_id', Auth::id())
            ->latest()
            ->get();

        return view('buyer.orders.index', compact('orders'));
    }

    // Tombol "Bayar" di daftar pesanan diarahkan ke halaman pembayaran
    public function pay(Order $order)
    {
        return redirect()->route('buyer.orders.checkout', $order);
    }

    // Halaman pembayaran: rekening seller, total, sisa waktu, dan form unggah bukti transfer
    public function checkout(Order $order)
    {
        $this->auctions->settleDue();

        $order->refresh()->load('product.seller');

        if ((int) $order->buyer_id !== (int) Auth::id()) {
            abort(403, 'Pesanan ini bukan milikmu.');
        }

        $seller = $order->product->seller;
        $sellerHasBank = $this->payments->hasBankAccount($seller);

        return view('buyer.orders.checkout', compact('order', 'seller', 'sellerHasBank'));
    }

    // Buyer mengunggah bukti transfer
    public function uploadProof(Request $request, Order $order)
    {
        $request->validate([
            'proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'proof.required' => 'Pilih foto bukti transfer terlebih dahulu.',
            'proof.image' => 'Bukti transfer harus berupa gambar.',
            'proof.max' => 'Ukuran bukti transfer maksimal 4 MB.',
        ]);

        $this->payments->submitProof($order, $request->user(), $request->file('proof'));

        return redirect()->route('buyer.orders.checkout', $order)
            ->with('success', 'Bukti transfer terkirim. Tunggu seller mengonfirmasi pembayaranmu.');
    }
}
