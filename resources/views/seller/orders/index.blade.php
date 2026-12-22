@extends('layouts.thrift')

@section('title', 'Penjualan - ThriftLoop')

@section('content')
@php
    $rupiah = fn ($amount) => 'Rp ' . number_format($amount, 0, ',', '.');
@endphp

<div class="card">
    <h2>Penjualan</h2>
    <p>Pesanan dari lelang yang sudah selesai. Cek bukti transfer dari buyer, lalu konfirmasi kalau dana sudah masuk ke rekeningmu.</p>

    @unless ($hasBank)
        <div class="alert alert-error">
            Kamu belum mengisi rekening tujuan transfer. Isi dulu di <a href="{{ route('settings.index') }}">Pengaturan</a> supaya buyer bisa membayar.
        </div>
    @endunless

    <p style="margin-top:8px;"><a href="{{ route('seller.auctions.index') }}">Lelang Saya</a> · <a href="{{ route('settings.index') }}">Pengaturan Rekening</a></p>
</div>

@forelse ($orders as $order)
    <div class="card">
        <div style="display:flex; justify-content:space-between; gap:16px; flex-wrap:wrap;">
            <div>
                <h3 style="margin:0 0 6px;">{{ $order->product->title }}</h3>
                <p style="margin:0;">Pembeli: <strong>{{ $order->buyer->name }}</strong></p>
                <p style="margin:4px 0 0;">Harga final: <strong>{{ $rupiah($order->final_price) }}</strong></p>
            </div>
            <div>
                @if ($order->payment_status === 'paid')
                    <span class="badge">Lunas{{ $order->paid_at ? ', ' . $order->paid_at->format('d M Y H:i') : '' }}</span>
                @elseif ($order->payment_status === 'failed')
                    <span class="badge">Dibatalkan, buyer tidak membayar</span>
                @elseif ($order->isAwaitingConfirmation())
                    <span class="badge">Perlu dicek</span>
                @else
                    <span class="badge">Menunggu transfer buyer</span>
                @endif
            </div>
        </div>

        @if ($order->payment_status === 'pending' && ! $order->isAwaitingConfirmation() && $order->payment_deadline)
            <p style="margin-top:12px;">Batas unggah bukti: {{ $order->payment_deadline->format('d M Y H:i') }} ({{ $order->payment_deadline->diffForHumans() }})</p>
        @endif

        @if ($order->isAwaitingConfirmation())
            <div style="margin-top:16px;">
                <p style="margin:0 0 8px;">Bukti transfer dikirim {{ $order->proof_submitted_at->format('d M Y H:i') }}:</p>
                <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">
                    <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti transfer" style="max-width:260px; border-radius:10px; border:1px solid #e5e2da;">
                </a>

                <div style="display:flex; gap:12px; margin-top:14px; flex-wrap:wrap; align-items:flex-start;">
                    <form action="{{ route('seller.orders.confirm', $order) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn">Konfirmasi Dana Masuk</button>
                    </form>

                    <form action="{{ route('seller.orders.reject', $order) }}" method="POST" style="flex:1; min-width:240px;">
                        @csrf
                        <input type="text" name="note" placeholder="Alasan penolakan, misal: dana belum masuk" required style="margin:0 0 8px;">
                        <button type="submit" class="btn btn-secondary">Tolak Bukti</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
@empty
    <div class="card">
        <p>Belum ada pesanan. Pesanan muncul setelah lelangmu selesai dengan pemenang.</p>
    </div>
@endforelse
@endsection
