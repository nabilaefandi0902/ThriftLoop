<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Services\AuctionService;
use Illuminate\Http\Request;

class BidController extends Controller
{
    public function __construct(private AuctionService $auctions)
    {
    }

    // Buyer memasang bid pada lelang
    public function store(Request $request, Auction $auction)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $this->auctions->placeBid($auction, $request->user(), (float) $validated['amount']);

        return redirect()->route('auctions.show', $auction)
            ->with('success', 'Bid kamu berhasil dipasang dan sekarang jadi bid tertinggi.');
    }
}
