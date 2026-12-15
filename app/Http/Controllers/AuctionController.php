<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Product;
use App\Services\AuctionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Halaman lelang untuk Seller: buka lelang, pantau, batalkan, dan Terima Bid Sekarang.
 */
class AuctionController extends Controller
{
    public function __construct(private AuctionService $auctions)
    {
    }

    // Menampilkan daftar lelang milik Seller ("Lelang Saya")
    public function index()
    {
        $this->auctions->settleDue();

        $auctions = Auction::with(['product', 'highestBidder', 'winner'])
            ->withCount('bids')
            ->whereHas('product', fn ($query) => $query->where('seller_id', Auth::id()))
            ->latest()
            ->get();

        return view('seller.auctions.index', compact('auctions'));
    }

    // Menampilkan form buka lelang untuk satu produk
    public function create(Product $product)
    {
        abort_if((int) $product->seller_id !== (int) Auth::id(), 403, 'Produk ini bukan milikmu.');

        if ($product->status !== 'verified') {
            return redirect()->route('seller.products.index')
                ->withErrors(['auction' => 'Lelang hanya bisa dibuka untuk produk yang sudah lolos kurasi.']);
        }

        return view('seller.auctions.create', [
            'product' => $product,
            'minStartPrice' => AuctionService::MIN_START_PRICE,
            'minIncrement' => AuctionService::MIN_BID_INCREMENT,
            'durations' => AuctionService::DURATION_DAYS,
        ]);
    }

    // Menyimpan lelang baru
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'start_price' => 'required|numeric|min:'.AuctionService::MIN_START_PRICE,
            'bid_increment' => 'required|numeric|min:'.AuctionService::MIN_BID_INCREMENT,
            'duration_days' => ['required', 'integer', Rule::in(AuctionService::DURATION_DAYS)],
        ]);

        $this->auctions->open($product, $request->user(), $validated);

        return redirect()->route('seller.auctions.index')
            ->with('success', 'Lelang berhasil dibuka.');
    }

    // Membatalkan lelang (hanya jika belum ada bid)
    public function cancel(Request $request, Auction $auction)
    {
        $this->auctions->cancel($auction, $request->user());

        return back()->with('success', 'Lelang dibatalkan. Produk kembali tersedia.');
    }

    // Terima Bid Sekarang: menutup lelang lebih awal dan menjual ke bid tertinggi
    public function accept(Request $request, Auction $auction)
    {
        $order = $this->auctions->acceptNow($auction, $request->user());

        return back()->with(
            'success',
            'Lelang ditutup. Barang terjual ke bid tertinggi seharga Rp '
                .number_format($order->final_price, 0, ',', '.')
                .'. Menunggu pembayaran pemenang.'
        );
    }
}
