<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Services\AuctionService;

/**
 * Halaman lelang untuk semua pengguna yang login: daftar lelang, detail, dan data real-time.
 */
class AuctionBrowseController extends Controller
{
    public function __construct(private AuctionService $auctions)
    {
    }

    // Menampilkan daftar lelang yang sedang berjalan
    public function index()
    {
        // Tutup dulu lelang yang sudah habis waktunya, supaya daftar selalu akurat.
        $this->auctions->settleDue();

        $auctions = Auction::with('product')
            ->withCount('bids')
            ->where('status', 'running')
            ->where('ends_at', '>', now())
            ->orderBy('ends_at')
            ->get();

        return view('auctions.index', compact('auctions'));
    }

    // Menampilkan detail lelang dan form pasang bid
    public function show(Auction $auction)
    {
        $this->auctions->settleDue();
        $auction->refresh();
        $auction->load(['product.seller', 'winner']);

        return view('auctions.show', [
            'auction' => $auction,
            'state' => $this->state($auction),
        ]);
    }

    // Data lelang terbaru dalam format JSON, diambil halaman detail setiap beberapa detik
    public function status(Auction $auction)
    {
        $this->auctions->settleDue();
        $auction->refresh();
        $auction->load('winner');

        return response()->json($this->state($auction));
    }

    private function state(Auction $auction): array
    {
        $bids = $auction->bids()
            ->with('buyer')
            ->orderByDesc('amount')
            ->limit(20)
            ->get()
            ->map(fn ($bid) => [
                'bidder' => Auction::maskName($bid->buyer?->name),
                'amount' => (float) $bid->amount,
                'time' => $bid->created_at->format('d M Y H:i:s'),
            ]);

        return [
            'status' => $auction->isRunning() ? 'running' : $auction->status,
            'current_price' => $auction->current_price !== null ? (float) $auction->current_price : null,
            'minimum_next_bid' => $auction->minimumNextBid(),
            'ends_at' => $auction->ends_at->toIso8601String(),
            'server_time' => now()->toIso8601String(),
            'closed_by' => $auction->closed_by,
            'winner' => $auction->winner ? Auction::maskName($auction->winner->name) : null,
            'bids' => $bids,
            'unread_notifications' => auth()->user()?->unreadNotifications()->count() ?? 0,
        ];
    }
}
