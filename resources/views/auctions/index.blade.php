@extends('layouts.thrift')

@section('title', 'Jelajahi Lelang - ThriftLoop')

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

    .auction-hero {
        position: relative;
        overflow: hidden;
        background: #234B3B;
        color: #F8F6F0;
        border-radius: 20px;
        padding: 45px 40px;
        margin-bottom: 35px;
        min-height: 250px;
        display: flex;
        align-items: center;
    }

    .auction-hero-content {
        position: relative;
        z-index: 2;
        max-width: 600px;
    }

    .auction-label {
        color: #C6D3C2;
        font-size: 11px;
        letter-spacing: 2.5px;
        margin-bottom: 20px;
    }

    .auction-hero h1 {
        font-family: Georgia, serif;
        font-size: clamp(36px, 4vw, 53px);
        line-height: 1.15;
        font-weight: normal;
        margin: 0 0 15px;
    }

    .auction-hero h1 span {
        color: #B9C9B1;
        font-style: italic;
    }

    .auction-hero p {
        color: #D4DED1;
        font-size: 14px;
        line-height: 1.8;
        max-width: 460px;
        margin: 0;
    }

    .hero-decoration {
        position: absolute;
        width: 300px;
        height: 300px;
        border: 1px solid rgba(234,240,232,.22);
        border-radius: 50%;
        right: 65px;
        top: -25px;
    }

    .hero-decoration::before {
        content: "";
        position: absolute;
        width: 205px;
        height: 205px;
        border: 1px solid rgba(234,240,232,.28);
        border-radius: 50%;
        top: 46px;
        left: 46px;
    }

    .hero-decoration::after {
        content: "";
        position: absolute;
        width: 115px;
        height: 115px;
        background: rgba(168,181,160,.18);
        border-radius: 50%;
        top: 91px;
        left: 91px;
    }

    .auction-section-title {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 15px;
        margin-bottom: 22px;
    }

    .auction-section-title h2 {
        color: #234B3B;
        font-family: Georgia, serif;
        font-size: 27px;
        font-weight: normal;
        margin: 0 0 7px;
    }

    .auction-section-title p {
        color: #858B82;
        font-size: 13px;
        margin: 0;
    }

    .auction-count {
        background: #EAF0E8;
        color: #45634F;
        padding: 9px 15px;
        border-radius: 30px;
        font-size: 12px;
        white-space: nowrap;
    }

    .auction-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .auction-card {
        background: white;
        border: 1px solid #E8E8E0;
        border-radius: 16px;
        padding: 23px;
        transition: .25s ease;
    }

    .auction-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(35,75,59,.09);
        border-color: #A8B5A0;
    }

    .card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .auction-thumb {
    width: 100%;
    height: 200px;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 16px;
    background: #F4F5EF;
    border: 1px solid #E8E8E0;
    display: flex;
    align-items: center;
    justify-content: center;
    }
    
    .auction-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    }
    
    .auction-thumb-empty {
    color: #858B82;
    font-size: 12px;
    }


    .live-label {
        color: #45634F;
        background: #EAF0E8;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 10px;
        letter-spacing: .7px;
    }

    .live-dot {
        display: inline-block;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #6C9471;
        margin-right: 5px;
    }

    .card-number {
        font-family: Georgia, serif;
        font-size: 21px;
        color: #C5CEC1;
    }

    .auction-card h3 {
        font-family: Georgia, serif;
        font-size: 22px;
        font-weight: normal;
        line-height: 1.35;
        margin: 0 0 12px;
        color: #234B3B;
    }

    .condition {
        color: #777F78;
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .price-box {
        background: #F4F5EF;
        padding: 17px;
        border-radius: 11px;
        margin-bottom: 16px;
    }

    .price-box small {
        display: block;
        font-size: 11px;
        color: #777F78;
        margin-bottom: 8px;
    }

    .price-box strong {
        font-size: 21px;
        color: #234B3B;
    }

    .bid-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #777F78;
        font-size: 12px;
        margin-bottom: 18px;
    }

    .bid-info strong {
        color: #45634F;
    }

    .auction-end {
        border-top: 1px solid #EAECE6;
        padding-top: 15px;
        margin-bottom: 18px;
        color: #777F78;
        font-size: 12px;
        line-height: 1.8;
    }

    .auction-end strong {
        color: #45634F;
    }

    .auction-button {
        display: block;
        background: #234B3B;
        color: white !important;
        text-align: center;
        padding: 13px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        transition: .2s;
    }

    .auction-button:hover {
        background: #315E49;
    }

    .auction-empty {
        background: #EAF0E8;
        border-radius: 17px;
        padding: 55px 25px;
        text-align: center;
    }

    .empty-circle {
        width: 72px;
        height: 72px;
        border: 1px solid #A8B5A0;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 20px;
        font-family: Georgia, serif;
        font-size: 34px;
        color: #45634F;
    }

    .auction-empty h3 {
        font-family: Georgia, serif;
        font-weight: normal;
        font-size: 26px;
        color: #234B3B;
        margin: 0 0 12px;
    }

    .auction-empty p {
        color: #68746A;
        font-size: 13px;
        line-height: 1.8;
        max-width: 420px;
        margin: auto;
    }

    @media(max-width: 900px) {
        .buyer-sidebar {
            width: 210px;
        }

        .buyer-main {
            padding: 28px 22px;
        }
    }

    @media(max-width: 650px) {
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

        .auction-hero {
            padding: 35px 25px;
        }

        .hero-decoration {
            right: -180px;
            opacity: .6;
        }

        .auction-section-title {
            align-items: flex-start;
            flex-direction: column;
        }

        .auction-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="buyer-dashboard">

    <aside class="buyer-sidebar">
        <div class="buyer-brand">ThriftLoop.</div>
        <div class="buyer-subtitle">RUANG PEMBELI</div>

        <div class="buyer-menu-label">MENU UTAMA</div>

        <div class="buyer-menu">
            <a href="{{ route('auctions.index') }}" class="active">
                Jelajahi Lelang
            </a>

            <a href="{{ route('buyer.orders.index') }}">
                Pesanan Saya
            </a>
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

        <div class="buyer-topline">
            ThriftLoop / Ruang Pembeli / Jelajahi Lelang
        </div>

        <section class="auction-hero">
            <div class="auction-hero-content">
                <div class="auction-label">
                    THRIFTLOOP / PASAR FASHION PRELOVED
                </div>

                <h1>Temukan Gaya.<br><span>Temukan Cerita.</span></h1>

                <p>
                    Temukan fashion preloved pilihan, berikan penawaran terbaik,
                    dan miliki barang unik yang punya cerita tersendiri.
                </p>
            </div>

            <div class="hero-decoration"></div>
        </section>

        <section>
            <div class="auction-section-title">
                <div>
                    <h2>Jelajahi Lelang</h2>
                    <p>Temukan dan ikuti penawaran yang sedang berlangsung.</p>
                </div>

                <div class="auction-count">
                    {{ $auctions->count() }} Lelang Aktif
                </div>
            </div>

            @if ($auctions->count() > 0)

                <div class="auction-grid">

                    @foreach ($auctions as $auction)

                        <article class="auction-card">

                            <div class="card-top">
                                <div class="live-label">
                                    <span class="live-dot"></span>
                                    SEDANG BERLANGSUNG
                                </div>

                                <div class="card-number">TL.</div>
                            </div>

                            <div class="auction-thumb">
                                @if ($auction->product && $auction->product->image)
                                    <img src="{{ asset('storage/' . $auction->product->image) }}" alt="{{ $auction->product->title }}">
                                @else
                                     <span class="auction-thumb-empty">Tidak ada foto produk</span>
                                @endif
                            </div>

                            <h3>{{ $auction->product->title }}</h3>

                            <div class="condition">
                                Kondisi {{ $auction->product->condition_percentage }}%
                                <br>
                                Ukuran {{ $auction->product->size_detail }}
                            </div>

                            <div class="price-box">
                                @if ($auction->current_price !== null)
                                    <small>Bid tertinggi saat ini</small>
                                    <strong>
                                        Rp {{ number_format($auction->current_price, 0, ',', '.') }}
                                    </strong>
                                @else
                                    <small>Harga awal lelang</small>
                                    <strong>
                                        Rp {{ number_format($auction->start_price, 0, ',', '.') }}
                                    </strong>
                                @endif
                            </div>

                            <div class="bid-info">
                                <span>Jumlah penawaran</span>
                                <strong>{{ $auction->bids_count }} Bid</strong>
                            </div>

                            <div class="auction-end">
                                Berakhir pada
                                <br>
                                <strong>
                                    {{ $auction->ends_at->format('d M Y, H:i') }}
                                </strong>
                                <br>
                                {{ $auction->ends_at->diffForHumans() }}
                            </div>

                            <a href="{{ route('auctions.show', $auction) }}"
                               class="auction-button">
                                Lihat Detail Lelang →
                            </a>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="auction-empty">
                    <div class="empty-circle">◇</div>

                    <h3>Lelang Segera Hadir</h3>

                    <p>
                        Belum ada lelang yang sedang berlangsung.
                        Nantikan berbagai pilihan fashion preloved menarik
                        yang akan hadir di ThriftLoop.
                    </p>
                </div>

            @endif
        </section>

    </main>
</div>

@endsection