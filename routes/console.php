<?php

use Illuminate\Foundation\Inspiring;
use App\Services\AuctionService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Menutup lelang yang waktunya habis dan memproses pemenang yang tidak membayar (runner-up).
// Dijalankan otomatis setiap menit oleh scheduler: php artisan schedule:work
Artisan::command('auctions:close', function (AuctionService $auctions) {
    $closed = $auctions->closeExpiredAuctions();
    $expired = $auctions->expireUnpaidOrders();

    $this->info("Lelang ditutup: {$closed}, order kedaluwarsa: {$expired}");
})->purpose('Menutup lelang yang sudah habis waktunya dan memproses order yang tidak dibayar');

Schedule::command('auctions:close')->everyMinute()->withoutOverlapping();
