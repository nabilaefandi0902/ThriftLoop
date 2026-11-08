<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Order hasil lelang: dicatat lelang asalnya dan batas waktu bayarnya (1x24 jam).
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('auction_id')->nullable()->after('product_id')
                ->constrained('auctions')->nullOnDelete();
            $table->dateTime('payment_deadline')->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('auction_id');
            $table->dropColumn('payment_deadline');
        });
    }
};
