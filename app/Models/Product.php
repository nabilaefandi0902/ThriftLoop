<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $fillable = [
        'seller_id',
        'title',
        'description',
        'base_price',
        'min_price',
        'condition_percentage',
        'size_detail',
        'image',
    ];

    /**
     * Relasi: Produk dimiliki oleh satu penjual.
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    /**
     * Relasi: Satu produk dapat dilelang lebih dari sekali
     * (misalnya lelang sebelumnya berakhir tanpa bid).
     */
    public function auctions(): HasMany
    {
        return $this->hasMany(Auction::class, 'product_id');
    }

    /**
     * Relasi: Lelang yang sedang berjalan untuk produk ini (paling banyak satu).
     */
    public function activeAuction(): HasOne
    {
        return $this->hasOne(Auction::class, 'product_id')->where('status', 'running');
    }

    /**
     * Relasi: Satu produk dapat memiliki banyak pesanan.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'product_id');
    }

    /**
     * Relasi: Satu produk dapat memiliki banyak catatan verifikasi.
     */
    public function verificationLogs(): HasMany
    {
        return $this->hasMany(VerificationLog::class, 'product_id');
    }
}
