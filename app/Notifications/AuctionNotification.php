<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/**
 * Notifikasi di dalam aplikasi untuk kejadian lelang
 * (bid tersalip, bid baru, menang lelang, gagal bayar, tawaran runner-up, dan lain-lain).
 * Disimpan di tabel notifications dan ditampilkan di halaman Notifikasi.
 */
class AuctionNotification extends Notification
{
    public function __construct(
        public string $message,
        public ?string $url = null,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => $this->message,
            'url' => $this->url,
        ];
    }
}
