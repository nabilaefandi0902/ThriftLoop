<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\AuctionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Pesanan milik Buyer, termasuk order hasil memenangkan lelang.
 */
class BuyerOrderController extends Controller
{
    public function __construct(private AuctionService $auctions)
    {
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

    // Simulasi pembayaran (sementara sebelum integrasi payment gateway)
    public function pay(Request $request, Order $order)
    {
        $this->auctions->markPaid($order, $request->user());

        return back()->with('success', 'Pembayaran berhasil (simulasi). Barang akan diproses.');
    }
}
