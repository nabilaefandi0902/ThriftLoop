<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sistem strike: pemenang lelang yang tidak membayar mendapat 1 strike.
     * Akun dengan 3 strike tidak bisa ikut atau membuka lelang selama 30 hari.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('strike_count')->default(0)->after('role');
            $table->timestamp('suspended_until')->nullable()->after('strike_count');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['strike_count', 'suspended_until']);
        });
    }
};
