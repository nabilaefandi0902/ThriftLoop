<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'buyer_id',
        'product_id',
        'auction_id',
        'final_price',
        'payment_status',
        'payment_deadline',
        'shipping_status',
        'payment_proof',
        'proof_submitted_at',
        'proof_rejection_note',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'payment_deadline' => 'datetime',
            'proof_submitted_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Relasi: Order hasil lelang berasal dari satu lelang.
     */
    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class, 'auction_id');
    }

    /**
     * Pesanan menunggu seller mengecek bukti transfer.
     */
    public function isAwaitingConfirmation(): bool
    {
        return $this->payment_status === 'pending' && $this->proof_submitted_at !== null;
    }

    /**
     * Relasi: Pesanan dimiliki oleh satu pembeli.
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    /**
     * Relasi: Pesanan terkait dengan satu produk.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Relasi: Satu pesanan dapat memiliki banyak ulasan.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'order_id');
    }
}
