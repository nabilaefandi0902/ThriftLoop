<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bukti transfer dari buyer dan konfirmasi dari seller.
     * payment_status tetap 'pending' selama bukti menunggu dicek seller,
     * lalu menjadi 'paid' setelah seller mengonfirmasi dana sudah masuk.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_proof')->nullable()->after('payment_deadline');
            $table->timestamp('proof_submitted_at')->nullable()->after('payment_proof');
            $table->string('proof_rejection_note')->nullable()->after('proof_submitted_at');
            $table->timestamp('paid_at')->nullable()->after('proof_rejection_note');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_proof', 'proof_submitted_at', 'proof_rejection_note', 'paid_at']);
        });
    }
};
