<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * Halaman Pengaturan akun: ganti nama, ganti password,
 * rekening tujuan transfer (khusus seller), dan pindah akun.
 */
class SettingsController extends Controller
{
    public function __construct(private PaymentService $payments)
    {
    }

    public function index(Request $request)
    {
        return view('settings.index', ['user' => $request->user()]);
    }

    // Ganti nama tampilan
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ], [
            'name.required' => 'Nama tidak boleh kosong.',
        ]);

        $request->user()->forceFill(['name' => $validated['name']])->save();

        return back()->with('success', 'Nama berhasil diperbarui.');
    }

    // Ganti password, wajib memasukkan password lama
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Masukkan password lama.',
            'current_password.current_password' => 'Password lama salah.',
            'password.required' => 'Masukkan password baru.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $request->user()->forceFill(['password' => Hash::make($request->password)])->save();

        return back()->with('success', 'Password berhasil diganti.');
    }

    // Rekening tujuan transfer (khusus seller)
    public function updateBank(Request $request)
    {
        if (! $request->user()->isSeller()) {
            abort(403, 'Rekening hanya untuk akun seller.');
        }

        $validated = $request->validate([
            'bank_name' => 'required|string|max:50',
            'bank_account_number' => 'required|digits_between:6,20',
            'bank_account_name' => 'required|string|max:255',
        ], [
            'bank_name.required' => 'Pilih nama bank.',
            'bank_account_number.required' => 'Masukkan nomor rekening.',
            'bank_account_number.digits_between' => 'Nomor rekening hanya angka, 6 sampai 20 digit.',
            'bank_account_name.required' => 'Masukkan nama pemilik rekening.',
        ]);

        $this->payments->saveBankAccount($request->user(), $validated);

        return back()->with('success', 'Rekening berhasil disimpan.');
    }

    // Pindah akun: keluar dari akun ini lalu diarahkan ke halaman login
    public function switchAccount(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Silakan masuk dengan akun lain.');
    }
}
