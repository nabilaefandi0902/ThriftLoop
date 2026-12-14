@extends('layouts.thrift')

@section('title', 'Pesanan Saya - ThriftLoop')

@push('styles')
<style>
    .buyer-dashboard {
        display: flex;
        min-height: 100vh;
        background: #F8F6F0;
        color: #252A26;
    }

    body:has(.buyer-dashboard) nav,
    body:has(.buyer-dashboard) footer {
        display: none !important;
    }

    .buyer-sidebar {
        width: 255px;
        flex-shrink: 0;
        background: #234B3B;
        color: white;
        padding: 30px 22px;
        display: flex;
        flex-direction: column;
    }

    .buyer-brand {
        font-size: 23px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .buyer-subtitle {
        color: #C7D5CA;
        font-size: 12px;
        letter-spacing: 2px;
        margin-bottom: 42px;
    }

    .buyer-menu-label {
        color: #A8B5A0;
        font-size: 11px;
        letter-spacing: 1.5px;
        margin: 0 0 14px 12px;
    }

    .buyer-menu a {
        display: block;
        color: #E5EBE5;
        text-decoration: none;
        padding: 13px 15px;
        border-radius: 10px;
        margin-bottom: 8px;
        font-size: 14px;
        transition: .2s;
    }

    .buyer-menu a.active,
    .buyer-menu a:hover {
        background: #315E49;
        color: white;
    }

    .buyer-profile {
        margin-top: auto;
        border-top: 1px solid rgba(255,255,255,.17);
        padding-top: 22px;
    }

    .buyer-profile-name {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .buyer-logout button {
        width: 100%;
        border: 1px solid rgba(255,255,255,.3);
        background: transparent;
        color: white;
        padding: 11px;
        border-radius: 9px;
        cursor: pointer;
        font-size: 13px;
    }

    .buyer-logout button:hover {
        background: rgba(255,255,255,.12);
    }

    .buyer-main {
        flex: 1;
        min-width: 0;
        padding: 38px 45px;
    }

    .buyer-topline {
        color: #777F78;
        font-size: 13px;
        margin-bottom: 25px;
    }

    .buyer-hero {
        position: relative;
        overflow: hidden;
        background: #EAF0E8;
        border-radius: 22px;
        padding: 34px 38px;
        margin-bottom: 28px;
    }

    .buyer-hero::after {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        border: 35px solid rgba(35,75,59,.08);
        border-radius: 50%;
        right: -45px;
        top: -85px;
    }

    .buyer-eyebrow {
        color: #52715D;
        font-size: 11px;
        letter-spacing: 2px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .buyer-hero h1 {
        color: #234B3B;
        font-size: 30px;
        margin: 0 0 10px;
    }

    .buyer-hero p {
        color: #65736A;
        font-size: 14px;
        line-height: 1.7;
        max-width: 600px;
        margin: 0;
    }

    .buyer-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 35px;
    }

    .buyer-stat {
        background: white;
        border: 1px solid #E8E8E0;
        border-radius: 16px;
        padding: 21px;
    }

    .buyer-stat span {
        color: #777F78;
        font-size: 13px;
    }

    .buyer-stat h2 {
        color: #234B3B;
        font-size: 28px;
        margin: 10px 0 0;
    }

    .buyer-section-title {
        margin-bottom: 18px;
    }

    .buyer-section-title h2 {
        color: #234B3B;
        font-size: 21px;
        margin: 0 0 6px;
    }

    .buyer-section-title p {
        color: #777F78;
        font-size: 13px;
        margin: 0;
    }

    .buyer-order-card {
        background: white;
        border: 1px solid #E8E8E0;
        border-radius: 17px;
        padding: 24px;
        margin-bottom: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 22px;
    }

    .buyer-order-info {
        min-width: 0;
    }

    .buyer-order-info h3 {
        color: #234B3B;
        font-size: 17px;
        margin: 0 0 12px;
    }

    .buyer-order-info p {
        color: #777F78;
        font-size: 13px;
        margin: 7px 0;
    }

    .buyer-price {
        color: #234B3B !important;
        font-size: 16px !important;
        font-weight: 700;
    }

    .buyer-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 30px;
        background: #F5EEDC;
        color: #94702B;
        font-size: 11px;
        font-weight: 700;
    }

    .buyer-badge.paid {
        background: #E5F1E8;
        color: #34734A;
    }

    .buyer-badge.failed {
        background: #EEEEEC;
        color: #777F78;
    }

    .buyer-order-action {
        flex-shrink: 0;
    }

    .buyer-pay-button {
        display: inline-block;
        background: #234B3B;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 12px 19px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .buyer-pay-button:hover {
        background: #315E49;
    }

    .buyer-empty {
        background: white;
        border: 1px dashed #C9D5C9;
        border-radius: 17px;
        padding: 45px 25px;
        text-align: center;
    }

    .buyer-empty h3 {
        color: #234B3B;
        margin: 0 0 10px;
    }

    .buyer-empty p {
        color: #777F78;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .buyer-empty a {
        display: inline-block;
        background: #234B3B;
        color: white;
        text-decoration: none;
        padding: 11px 20px;
        border-radius: 9px;
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .buyer-sidebar {
            width: 210px;
        }

        .buyer-main {
            padding: 28px 22px;
        }

        .buyer-stats {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 650px) {
        .buyer-dashboard {
            flex-direction: column;
        }

        .buyer-sidebar {
            width: 100%;
            padding: 22px;
        }

        .buyer-subtitle {
            margin-bottom: 20px;
        }

        .buyer-profile {
            margin-top: 20px;
        }

        .buyer-main {
            padding: 22px 16px;
        }

        .buyer-hero {
            padding: 27px 23px;
        }

        .buyer-hero h1 {
            font-size: 25px;
        }

        .buyer-order-card {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')
@php
    $totalPesanan = $orders->count();
    $menungguPembayaran = $orders->where('payment_status', 'pending')->count();
    $pesananSelesai = $orders->where('payment_status', 'paid')->count();

    $labels = [
        'pending' => 'Menunggu Pembayaran',
        'paid' => 'Sudah Dibayar',
        'failed' => 'Batal (Lewat Batas Bayar)'
    ];
@endphp

<div class="buyer-dashboard">

    <aside class="buyer-sidebar">
        <div class="buyer-brand">ThriftLoop.</div>
        <div class="buyer-subtitle">RUANG PEMBELI</div>

        <div class="buyer-menu-label">MENU UTAMA</div>

        <div class="buyer-menu">
            <a href="{{ route('auctions.index') }}">Jelajahi Lelang</a>
            <a href="{{ route('buyer.orders.index') }}" class="active">Pesanan Saya</a>
        </div>

        <div class="buyer-profile">
            <div class="buyer-profile-name">Ruang Pembeli</div>

            <form action="{{ route('logout') }}" method="POST" class="buyer-logout">
                @csrf
                <button type="submit">Keluar dari Akun</button>
            </form>
        </div>
    </aside>

    <main class="buyer-main">
        <div class="buyer-topline">ThriftLoop / Ruang Pembeli / Pesanan Saya</div>

        <section class="buyer-hero">
            <div class="buyer-eyebrow">RUANG PEMBELI</div>
            <h1>Pesanan Saya</h1>
            <p>
                Selamat datang di ruang pembeli ThriftLoop.
                Pantau barang hasil lelang yang berhasil kamu menangkan
                dan selesaikan pembayaran sebelum batas waktunya.
            </p>
        </section>

        <section class="buyer-stats">
            <div class="buyer-stat">
                <span>Total Pesanan</span>
                <h2>{{ $totalPesanan }}</h2>
            </div>

            <div class="buyer-stat">
                <span>Menunggu Pembayaran</span>
                <h2>{{ $menungguPembayaran }}</h2>
            </div>

            <div class="buyer-stat">
                <span>Sudah Dibayar</span>
                <h2>{{ $pesananSelesai }}</h2>
            </div>
        </section>

        <section>
            <div class="buyer-section-title">
                <h2>Riwayat Pesanan</h2>
                <p>Daftar barang yang berhasil kamu menangkan melalui lelang.</p>
            </div>

            @forelse ($orders as $order)
                <article class="buyer-order-card">
                    <div class="buyer-order-info">
                        <h3>{{ $order->product->title }}</h3>

                        <p class="buyer-price">
                            Harga Final:
                            Rp {{ number_format($order->final_price, 0, ',', '.') }}
                        </p>

                        <span class="buyer-badge {{ $order->payment_status === 'paid' ? 'paid' : ($order->payment_status === 'failed' ? 'failed' : '') }}">
                            {{ $labels[$order->payment_status] ?? $order->payment_status }}
                        </span>

                        @if ($order->payment_status === 'pending' && $order->payment_deadline)
                            <p>
                                Bayar sebelum
                                {{ $order->payment_deadline->format('d M Y H:i') }}
                                ({{ $order->payment_deadline->diffForHumans() }})
                            </p>
                        @endif
                    </div>

                    @if ($order->payment_status === 'pending' && $order->payment_deadline)
                        <div class="buyer-order-action">
                            <form action="{{ route('buyer.orders.pay', $order) }}" method="POST">
                                @csrf
                                <button type="submit" class="buyer-pay-button">
                                    Bayar Sekarang
                                </button>
                            </form>
                        </div>
                    @endif
                </article>
            @empty
                <div class="buyer-empty">
                    <h3>Belum Ada Pesanan</h3>
                    <p>
                        Kamu belum memenangkan lelang apa pun.
                        Yuk, temukan barang menarik dan ikuti lelangnya!
                    </p>
                    <a href="{{ route('auctions.index') }}">Jelajahi Lelang</a>
                </div>
            @endforelse
        </section>
    </main>
</div>
@endsection