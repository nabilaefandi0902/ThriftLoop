<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambah status produk untuk alur lelang:
     * bidding          = lelang sedang berjalan
     * awaiting_payment = lelang selesai, menunggu pemenang membayar
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->enum('status', [
                'pending_curation', 'verified', 'rejected', 'bidding', 'awaiting_payment', 'sold',
            ])->default('pending_curation')->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->enum('status', ['pending_curation', 'verified', 'rejected', 'sold'])
                ->default('pending_curation')->change();
        });
    }
};
