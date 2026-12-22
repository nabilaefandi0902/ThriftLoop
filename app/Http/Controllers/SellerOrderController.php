<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\AuctionService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Halaman Penjualan untuk Seller: melihat pesanan hasil lelang,
 * mengecek bukti transfer, lalu mengonfirmasi atau menolaknya.
 */
class SellerOrderController extends Controller
{
    public function __construct(
        private AuctionService $auctions,
        private PaymentService $payments,
    ) {
    }

    // Daftar pesanan untuk produk milik seller
    public function index()
    {
        $this->auctions->settleDue();

        $orders = Order::with(['product', 'buyer'])
            ->whereHas('product', fn ($query) => $query->where('seller_id', Auth::id()))
            ->latest()
            ->get();

        $hasBank = $this->payments->hasBankAccount(Auth::user());

        return view('seller.orders.index', compact('orders', 'hasBank'));
    }

    // Seller mengonfirmasi dana sudah masuk
    public function confirm(Request $request, Order $order)
    {
        $this->payments->confirm($order, $request->user());

        return back()->with('success', 'Pembayaran dikonfirmasi. Barang berstatus terjual.');
    }

    // Seller menolak bukti transfer
    public function reject(Request $request, Order $order)
    {
        $validated = $request->validate([
            'note' => 'required|string|max:255',
        ], [
            'note.required' => 'Tulis alasan penolakan supaya buyer tahu apa yang harus diperbaiki.',
        ]);

        $this->payments->reject($order, $request->user(), $validated['note']);

        return back()->with('success', 'Bukti transfer ditolak. Buyer diminta mengunggah ulang.');
    }
}
