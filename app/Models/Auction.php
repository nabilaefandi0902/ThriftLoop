<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Auction extends Model
{
    protected $fillable = [
        'product_id',
        'start_price',
        'bid_increment',
        'current_price',
        'highest_bidder_id',
        'ends_at',
        'winner_id',
        'closed_by',
        'status',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'ends_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    /**
     * Relasi: Lelang dimiliki oleh satu produk.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Relasi: Satu lelang menerima banyak bid.
     */
    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'auction_id');
    }

    /**
     * Relasi: Pemegang bid tertinggi saat ini.
     */
    public function highestBidder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'highest_bidder_id');
    }

    /**
     * Relasi: Pemenang lelang (diisi saat lelang ditutup).
     */
    public function winner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    /**
     * Relasi: Order yang dibuat dari lelang ini (pemenang atau runner-up).
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'auction_id');
    }

    public function isRunning(): bool
    {
        return $this->status === 'running' && $this->ends_at->isFuture();
    }

    /**
     * Nominal bid minimal yang boleh dipasang berikutnya.
     * Belum ada bid  -> harga awal.
     * Sudah ada bid  -> bid tertinggi + kelipatan.
     */
    public function minimumNextBid(): float
    {
        if ($this->current_price === null) {
            return (float) $this->start_price;
        }

        return (float) $this->current_price + (float) $this->bid_increment;
    }

    /**
     * Menyamarkan nama bidder supaya privasi terjaga. Contoh: "Nizar" -> "N***r".
     */
    public static function maskName(?string $name): string
    {
        if (! $name) {
            return '-';
        }

        $name = trim($name);

        if (mb_strlen($name) <= 2) {
            return mb_substr($name, 0, 1).'***';
        }

        return mb_substr($name, 0, 1).'***'.mb_substr($name, -1);
    }
}
