<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel lelang: satu baris = satu sesi lelang untuk satu produk.
     */
    public function up(): void
    {
        Schema::create('auctions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->decimal('start_price', 12, 2);   // harga awal lelang
            $table->decimal('bid_increment', 12, 2); // kelipatan bid minimal
            $table->decimal('current_price', 12, 2)->nullable(); // bid tertinggi saat ini
            $table->foreignId('highest_bidder_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('ends_at')->index();    // waktu selesai (bisa bertambah karena anti-sniping)
            $table->foreignId('winner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('closed_by', ['system', 'seller'])->nullable(); // seller = lewat "Terima Bid Sekarang"
            $table->enum('status', ['running', 'finished', 'no_winner', 'cancelled'])->default('running');
            $table->dateTime('closed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auctions');
    }
};
