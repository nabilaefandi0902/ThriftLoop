@extends('layouts.thrift')

@section('title', 'Pengaturan - ThriftLoop')

@section('content')
<div class="card">
    <h2>Pengaturan</h2>
    <p>Masuk sebagai <strong>{{ $user->name }}</strong> ({{ $user->email }}) · {{ ucfirst($user->role) }}</p>
</div>

<div class="card">
    <h2>Ganti Nama</h2>
    <form action="{{ route('settings.profile') }}" method="POST">
        @csrf
        @method('PUT')
        <label for="name">Nama</label>
        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
        <button type="submit" class="btn">Simpan Nama</button>
    </form>
</div>

<div class="card">
    <h2>Ganti Password</h2>
    <form action="{{ route('settings.password') }}" method="POST">
        @csrf
        @method('PUT')
        <label for="current_password">Password lama</label>
        <input type="password" name="current_password" id="current_password" required>

        <label for="password">Password baru (minimal 8 karakter)</label>
        <input type="password" name="password" id="password" required>

        <label for="password_confirmation">Ulangi password baru</label>
        <input type="password" name="password_confirmation" id="password_confirmation" required>

        <button type="submit" class="btn">Ganti Password</button>
    </form>
</div>

@if ($user->isSeller())
    <div class="card">
        <h2>Rekening Tujuan Transfer</h2>
        <p>Pemenang lelang akan mentransfer pembayaran langsung ke rekening ini. Wajib diisi sebelum membuka lelang.</p>
        <form action="{{ route('settings.bank') }}" method="POST">
            @csrf
            @method('PUT')
            <label for="bank_name">Bank</label>
            <select name="bank_name" id="bank_name" required>
                <option value="">Pilih bank</option>
                @foreach (['BCA', 'BNI', 'BRI', 'Mandiri', 'BSI', 'CIMB Niaga', 'Permata', 'SeaBank', 'Jago', 'Lainnya'] as $bank)
                    <option value="{{ $bank }}" @selected(old('bank_name', $user->bank_name) === $bank)>{{ $bank }}</option>
                @endforeach
            </select>

            <label for="bank_account_number">Nomor rekening</label>
            <input type="text" inputmode="numeric" name="bank_account_number" id="bank_account_number" value="{{ old('bank_account_number', $user->bank_account_number) }}" required>

            <label for="bank_account_name">Atas nama</label>
            <input type="text" name="bank_account_name" id="bank_account_name" value="{{ old('bank_account_name', $user->bank_account_name) }}" required>

            <button type="submit" class="btn">Simpan Rekening</button>
        </form>
        <p style="margin-top:12px;"><a href="{{ route('seller.orders.index') }}">Lihat Penjualan</a></p>
    </div>
@endif

<div class="card">
    <h2>Pindah Akun</h2>
    <p>Keluar dari akun ini lalu masuk dengan akun lain.</p>
    <form action="{{ route('settings.switch') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-secondary">Pindah Akun</button>
    </form>
</div>
@endsection
