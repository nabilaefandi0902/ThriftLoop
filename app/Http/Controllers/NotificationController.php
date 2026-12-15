<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Halaman notifikasi lelang untuk semua pengguna yang login
 * (bid tersalip, bid baru, menang lelang, gagal bayar, tawaran runner-up).
 */
class NotificationController extends Controller
{
    // Menampilkan notifikasi terbaru milik pengguna yang login
    public function index(Request $request)
    {
        $notifications = $request->user()->notifications()->latest()->limit(50)->get();
        $unreadIds = $notifications->whereNull('read_at')->pluck('id')->all();

        return view('notifications.index', compact('notifications', 'unreadIds'));
    }

    // Menandai semua notifikasi sebagai sudah dibaca
    public function markAllRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
