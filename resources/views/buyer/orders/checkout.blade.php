@extends('layouts.thrift')

@section('title', 'Pembayaran - ThriftLoop')

@section('content')
@php
    $rupiah = fn ($amount) => 'Rp ' . number_format($amount, 0, ',', '.');
@endphp

<div class="card">
    <p style="margin:0 0 6px;"><a href="{{ route('buyer.orders.index') }}">&larr; Kembali ke Pesanan Saya</a></p>
    <h2>Pembayaran</h2>
    <p>Transfer langsung ke rekening seller, lalu unggah bukti transfer. Seller akan mengecek dan mengonfirmasi pembayaranmu.</p>

    <table style="margin-top:16px;">
        <tr><th style="width:40%;">Barang</th><td>{{ $order->product->title }}</td></tr>
        <tr><th>Total yang harus dibayar</th><td><strong>{{ $rupiah($order->final_price) }}</strong></td></tr>
        <tr>
            <th>Status</th>
            <td>
                @if ($order->payment_status === 'paid')
                    <span class="badge">Sudah dibayar</span>
                @elseif ($order->payment_status === 'failed')
                    <span class="badge">Dibatalkan, lewat batas waktu</span>
                @elseif ($order->isAwaitingConfirmation())
                    <span class="badge">Menunggu konfirmasi seller</span>
                @else
                    <span class="badge">Menunggu pembayaran</span>
                @endif
            </td>
        </tr>
        @if ($order->payment_status === 'pending' && ! $order->isAwaitingConfirmation() && $order->payment_deadline)
            <tr>
                <th>Batas unggah bukti</th>
                <td>{{ $order->payment_deadline->format('d M Y H:i') }} ({{ $order->payment_deadline->diffForHumans() }})</td>
            </tr>
        @endif
    </table>
</div>

@if ($order->payment_status === 'pending')
    <div class="card">
        <h2>Rekening Tujuan</h2>

        @if ($sellerHasBank)
            <table>
                <tr><th style="width:40%;">Bank</th><td>{{ $seller->bank_name }}</td></tr>
                <tr><th>Nomor rekening</th><td><strong>{{ $seller->bank_account_number }}</strong></td></tr>
                <tr><th>Atas nama</th><td>{{ $seller->bank_account_name }}</td></tr>
            </table>
            <p style="margin-top:12px;">Transfer tepat <strong>{{ $rupiah($order->final_price) }}</strong> agar seller mudah mencocokkan pembayaranmu.</p>
        @else
            <div class="alert alert-error">Seller belum mengisi rekening tujuan transfer. Tunggu sebentar atau hubungi seller.</div>
        @endif
    </div>

    <div class="card">
        <h2>Bukti Transfer</h2>

        @if ($order->isAwaitingConfirmation())
            <p>Bukti transfer sudah dikirim pada {{ $order->proof_submitted_at->format('d M Y H:i') }}. Seller sedang mengecek pembayaranmu.</p>
            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">
                <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti transfer" style="max-width:260px; border-radius:10px; border:1px solid #e5e2da;">
            </a>
        @else
            @if ($order->proof_rejection_note)
                <div class="alert alert-error">Bukti sebelumnya ditolak seller: {{ $order->proof_rejection_note }}. Silakan unggah ulang.</div>
            @endif

            <form action="{{ route('buyer.orders.proof', $order) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label for="proof">Foto bukti transfer (struk atau screenshot m-banking, maks. 4 MB)</label>
                <input type="file" name="proof" id="proof" accept="image/*" required @disabled(! $sellerHasBank)>
                <button type="submit" class="btn" @disabled(! $sellerHasBank)>Kirim Bukti Transfer</button>
            </form>
        @endif
    </div>
@elseif ($order->payment_status === 'paid')
    <div class="card">
        <h2>Pembayaran Selesai</h2>
        <p>Seller sudah mengonfirmasi pembayaranmu{{ $order->paid_at ? ' pada ' . $order->paid_at->format('d M Y H:i') : '' }}. Terima kasih!</p>
    </div>
@else
    <div class="card">
        <h2>Pesanan Dibatalkan</h2>
        <p>Bukti transfer tidak diunggah sebelum batas waktu, sehingga pesanan dibatalkan dan barang ditawarkan ke penawar berikutnya.</p>
    </div>
@endif
@endsection
