@extends('layouts.thrift')

@section('title', 'Lelang Saya - ThriftLoop')

@php
    $labels = [
        'running' => 'Berjalan',
        'finished' => 'Selesai',
        'no_winner' => 'Tanpa Pemenang',
        'cancelled' => 'Dibatalkan'
    ];

    $totalLelang = $auctions->count();
    $lelangBerjalan = $auctions->where('status', 'running')->count();
    $lelangSelesai = $auctions->where('status', 'finished')->count();
@endphp

@push('styles')
<style>
    body:has(.seller-dashboard) nav {
        display: none !important;
    }

    .seller-dashboard {
        --forest: #1D4032;
        --forest-light: #315C48;
        --sage: #A8B5A0;
        --cream: #F7F5EE;
        --ink: #252B26;
        --muted: #858B82;
        --line: #E8E8DF;

        display: flex;
        min-height: 850px;
        margin: -1px;
        background: var(--cream);
        color: var(--ink);
        font-family: Arial, sans-serif;
    }

    /* SIDEBAR */
    .seller-sidebar {
        width: 255px;
        flex-shrink: 0;
        background: var(--forest);
        color: white;
        padding: 32px 21px;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }

    .seller-sidebar::after {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 50%;
        bottom: -110px;
        left: -100px;
        pointer-events: none;
    }

    .seller-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0 8px 35px;
        border-bottom: 1px solid rgba(255,255,255,.13);
    }

    .seller-brand-mark {
        width: 42px;
        height: 42px;
        border: 1px solid rgba(255,255,255,.4);
        border-radius: 13px;
        display: grid;
        place-items: center;
        font-family: Georgia, serif;
        font-size: 23px;
        color: #D9E4D5;
    }

    .seller-brand-name {
        font-family: Georgia, serif;
        font-size: 21px;
    }

    .seller-brand-caption {
        display: block;
        color: #B8C9BA;
        font-size: 9px;
        letter-spacing: 2px;
        margin-top: 5px;
    }

    .seller-side-label {
        color: #9FB4A2;
        font-size: 9px;
        letter-spacing: 2px;
        font-weight: bold;
        padding: 29px 10px 13px;
    }

    .seller-side-link {
        display: flex;
        align-items: center;
        gap: 13px;
        color: #D4DFD5;
        text-decoration: none;
        padding: 13px 14px;
        border-radius: 11px;
        font-size: 12px;
        margin-bottom: 7px;
        transition: .2s ease;
    }

    .seller-side-link:hover,
    .seller-side-link.active {
        background: rgba(255,255,255,.13);
        color: #fff;
    }

    .seller-side-icon {
        width: 22px;
        text-align: center;
        font-size: 17px;
    }

    .seller-sidebar-bottom {
        margin-top: auto;
        padding-top: 25px;
        position: relative;
        z-index: 1;
    }

    .seller-profile {
        background: rgba(255,255,255,.09);
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 14px;
        padding: 15px 12px;
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .seller-avatar {
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        background: #D9E4D5;
        color: var(--forest);
        border-radius: 50%;
        font-family: Georgia, serif;
        font-size: 17px;
        flex-shrink: 0;
    }

    .seller-profile-info strong {
        display: block;
        font-size: 11px;
        color: white;
    }

    .seller-profile-info small {
        color: #B9C9BA;
        font-size: 10px;
        display: block;
        margin-top: 4px;
    }

    .seller-logout {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 14px;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 11px;
        background: transparent;
        color: #E3EAE2;
        font-size: 12px;
        cursor: pointer;
        text-align: left;
        transition: .2s ease;
    }

    .seller-logout:hover {
        background: rgba(255,255,255,.13);
        color: white;
    }

    /* MAIN */
    .seller-main {
        flex: 1;
        min-width: 0;
        padding: 35px 42px 65px;
    }

    .seller-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 34px;
    }

    .seller-breadcrumb {
        color: var(--muted);
        font-size: 11px;
        letter-spacing: .5px;
    }

    .seller-breadcrumb span {
        color: var(--forest);
        font-weight: bold;
    }

    .seller-top-tag {
        color: var(--muted);
        font-size: 11px;
        border: 1px solid var(--line);
        background: white;
        border-radius: 30px;
        padding: 10px 15px;
    }

    /* HERO */
    .seller-hero {
        background: var(--forest);
        border-radius: 22px;
        padding: 38px 40px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 27px;
    }

    .seller-hero::before {
        content: "";
        position: absolute;
        width: 310px;
        height: 310px;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%;
        right: -80px;
        top: -190px;
    }

    .seller-hero::after {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 50%;
        right: 45px;
        bottom: -145px;
    }

    .seller-hero-content {
        position: relative;
        z-index: 1;
        max-width: 600px;
    }

    .seller-hero-eyebrow {
        color: #C5D6C4;
        font-size: 10px;
        letter-spacing: 2.5px;
        font-weight: bold;
        margin-bottom: 17px;
    }

    .seller-hero h1 {
        font-family: Georgia, serif;
        font-weight: 400;
        font-size: clamp(30px, 3.5vw, 43px);
        line-height: 1.15;
        margin: 0 0 13px;
    }

    .seller-hero p {
        color: #D5E0D5;
        font-size: 12px;
        line-height: 1.9;
        max-width: 450px;
        margin: 0;
    }

    .seller-hero-decoration {
        position: absolute;
        right: 48px;
        top: 50%;
        transform: translateY(-50%);
        width: 130px;
        height: 130px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-family: Georgia, serif;
        font-size: 55px;
        color: #D5E0D5;
        z-index: 1;
    }

    /* STATS */
    .seller-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 43px;
    }

    .seller-stat {
        border-radius: 17px;
        padding: 22px;
        min-height: 135px;
    }

    .seller-stat:first-child {
        background: #E4EBDD;
    }

    .seller-stat:nth-child(2) {
        background: white;
        border: 1px solid var(--line);
    }

    .seller-stat:nth-child(3) {
        background: #EAE7D9;
    }

    .seller-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .seller-stat-title {
        font-size: 11px;
        color: #677267;
    }

    .seller-stat-icon {
        font-size: 20px;
        color: var(--forest-light);
    }

    .seller-stat-number {
        font-family: Georgia, serif;
        font-size: 37px;
        color: var(--forest);
        margin-top: 18px;
        line-height: 1;
    }

    .seller-stat-note {
        font-size: 10px;
        color: #828B80;
        margin-top: 8px;
    }

    /* SECTION */
    .seller-section-head {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 15px;
        margin-bottom: 20px;
    }

    .seller-section-overline {
        color: #899487;
        font-size: 9px;
        letter-spacing: 2px;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .seller-section-head h2 {
        font-family: Georgia, serif;
        font-size: 29px;
        font-weight: 400;
        color: var(--forest);
        margin: 0;
    }

    .seller-section-head p {
        color: var(--muted);
        font-size: 11px;
        margin: 7px 0 0;
    }

    .seller-count-pill {
        background: var(--forest);
        color: white;
        border-radius: 30px;
        padding: 10px 15px;
        font-size: 10px;
        white-space: nowrap;
    }

    /* ALERT */
    .seller-alert {
        border-radius: 12px;
        padding: 14px 17px;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .seller-success {
        background: #E4F0E4;
        color: #315E49;
        border: 1px solid #C9DDC9;
    }

    .seller-error {
        background: #FFF0ED;
        color: #A04435;
        border: 1px solid #F2D1CA;
    }

    /* AUCTION CARDS */
    .seller-auction-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .seller-auction-card {
        background: white;
        border: 1px solid var(--line);
        border-radius: 17px;
        padding: 23px;
        transition: .25s ease;
        position: relative;
        overflow: hidden;
    }

    .seller-auction-card:hover {
        transform: translateY(-4px);
        border-color: #B5C5B2;
        box-shadow: 0 13px 30px rgba(29,64,50,.08);
    }

    .seller-auction-card::before {
        content: "";
        position: absolute;
        width: 4px;
        height: 55px;
        background: var(--sage);
        left: 0;
        top: 24px;
        border-radius: 0 5px 5px 0;
    }

    .seller-auction-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
    }

    .seller-auction-index {
        font-size: 9px;
        color: #A1A99D;
        letter-spacing: 1.5px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .seller-auction-card h3 {
        font-family: Georgia, serif;
        font-size: 22px;
        font-weight: 400;
        color: var(--forest);
        margin: 0;
        overflow-wrap: anywhere;
    }

    .seller-auction-status {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 9px;
        font-weight: bold;
        white-space: nowrap;
        background: #E4EBDD;
        color: #315E49;
    }

    .seller-auction-status.grey {
        background: #F0F0EC;
        color: #777F78;
    }

    .seller-auction-accepted {
        display: inline-block;
        margin-top: 10px;
        font-size: 10px;
        color: #8B6A2D;
        background: #F8F0DC;
        padding: 7px 10px;
        border-radius: 20px;
    }

    .seller-auction-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        background: #F7F7F1;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 15px;
    }

    .seller-auction-detail small {
        display: block;
        color: #92998F;
        font-size: 9px;
        margin-bottom: 7px;
    }

    .seller-auction-detail strong {
        color: var(--forest);
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .seller-auction-info {
        color: #777F78;
        font-size: 11px;
        line-height: 1.8;
        margin: 13px 0 18px;
        padding: 12px;
        background: #FAFAF7;
        border-radius: 9px;
    }

    .seller-auction-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        border-top: 1px solid #EEEEEA;
        padding-top: 17px;
    }

    .seller-auction-actions form {
        margin: 0;
    }

    .seller-auction-actions .seller-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        border: none;
        cursor: pointer;
        border-radius: 9px;
        padding: 11px 14px;
        font-size: 10px;
        font-weight: bold;
        transition: .2s ease;
    }

    .seller-btn.primary {
        background: var(--forest);
        color: white;
    }

    .seller-btn.primary:hover {
        background: var(--forest-light);
        transform: translateY(-2px);
    }

    .seller-btn.secondary {
        background: #EAF0E8;
        color: var(--forest);
    }

    .seller-btn.secondary:hover {
        background: #DCE7D9;
    }

    .seller-btn.warning {
        background: #F8EBDD;
        color: #94622F;
    }

    .seller-btn.warning:hover {
        background: #F1DFC9;
    }

    /* EMPTY */
    .seller-empty {
        background: white;
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 55px 20px;
        text-align: center;
    }

    .seller-empty-icon {
        font-family: Georgia, serif;
        font-size: 45px;
        color: #8DA18A;
        margin-bottom: 13px;
    }

    .seller-empty h3 {
        font-family: Georgia, serif;
        color: var(--forest);
        font-weight: 400;
        font-size: 24px;
        margin: 0 0 10px;
    }

    .seller-empty p {
        font-size: 11px;
        color: #92998F;
        line-height: 1.8;
        margin: 0 0 20px;
    }

    .seller-empty-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--forest);
        color: white !important;
        text-decoration: none;
        border-radius: 9px;
        padding: 12px 17px;
        font-size: 11px;
        font-weight: bold;
    }

    .seller-footer {
        border-top: 1px solid var(--line);
        margin-top: 45px;
        padding-top: 19px;
        display: flex;
        justify-content: space-between;
        gap: 12px;
        color: #9A9F96;
        font-size: 9px;
        letter-spacing: .5px;
    }

    @media(max-width: 1050px) {
        .seller-main {
            padding: 28px 25px 50px;
        }

        .seller-sidebar {
            width: 215px;
        }

        .seller-hero-decoration {
            right: 25px;
            width: 100px;
            height: 100px;
        }
    }

    @media(max-width: 760px) {
        .seller-dashboard {
            flex-direction: column;
        }

        .seller-sidebar {
            width: 100%;
            padding: 18px;
        }

        .seller-brand {
            padding-bottom: 15px;
        }

        .seller-side-label {
            padding-top: 16px;
        }

        .seller-sidebar-bottom {
            margin-top: 12px;
            padding-top: 10px;
        }

        .seller-main {
            padding: 23px 16px 40px;
        }

        .seller-hero {
            padding: 28px 24px;
        }

        .seller-hero-decoration {
            display: none;
        }

        .seller-stats,
        .seller-auction-list {
            grid-template-columns: 1fr;
        }

        .seller-section-head {
            align-items: start;
            flex-direction: column;
        }

        .seller-footer {
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')
<div class="seller-dashboard">

    <aside class="seller-sidebar">

        <div class="seller-brand">
            <div class="seller-brand-mark">T</div>
            <div>
                <div class="seller-brand-name">ThriftLoop</div>
                <span class="seller-brand-caption">SECOND LIFE, NEW STORY</span>
            </div>
        </div>

        <div class="seller-side-label">MENU UTAMA</div>

        <a href="{{ route('seller.products.index') }}" class="seller-side-link">
            <span class="seller-side-icon">▦</span>
            Produk Saya
        </a>

        <a href="{{ route('seller.auctions.index') }}" class="seller-side-link active">
            <span class="seller-side-icon">◇</span>
            Lelang Saya
        </a>

        <div class="seller-side-label">AKUN</div>

        <div class="seller-profile">
            <div class="seller-avatar">S</div>
            <div class="seller-profile-info">
                <strong>Ruang Penjual</strong>
                <small>Pengelola Produk</small>
            </div>
        </div>

        <div class="seller-sidebar-bottom">
            <div class="seller-side-label">AKSES AKUN</div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="seller-logout">
                    <span>↪</span>
                    Keluar dari Akun
                </button>
            </form>

            <div class="seller-side-label">THRIFTLOOP © 2026</div>
        </div>

    </aside>

    <main class="seller-main">

        <div class="seller-topbar">
            <div class="seller-breadcrumb">
                THRIFTLOOP &nbsp;/&nbsp; <span>LELANG SAYA</span>
            </div>
            <div class="seller-top-tag">RUANG PENJUAL</div>
        </div>

        <section class="seller-hero">
            <div class="seller-hero-content">
                <div class="seller-hero-eyebrow">THRIFTLOOP / SELLER SPACE</div>
                <h1>Kelola Lelang,<br>Raih Pemilik Baru.</h1>
                <p>
                    Pantau perkembangan lelang, lihat penawaran yang masuk,
                    dan tentukan kapan waktu yang tepat untuk menerima bid.
                </p>
            </div>
            <div class="seller-hero-decoration">T</div>
        </section>

        <section class="seller-stats">

            <div class="seller-stat">
                <div class="seller-stat-top">
                    <span class="seller-stat-title">Total Lelang</span>
                    <span class="seller-stat-icon">▤</span>
                </div>
                <div class="seller-stat-number">{{ $totalLelang }}</div>
                <div class="seller-stat-note">Seluruh lelang milikmu</div>
            </div>

            <div class="seller-stat">
                <div class="seller-stat-top">
                    <span class="seller-stat-title">Lelang Berjalan</span>
                    <span class="seller-stat-icon">◇</span>
                </div>
                <div class="seller-stat-number">{{ $lelangBerjalan }}</div>
                <div class="seller-stat-note">Lelang yang masih berlangsung</div>
            </div>

            <div class="seller-stat">
                <div class="seller-stat-top">
                    <span class="seller-stat-title">Lelang Selesai</span>
                    <span class="seller-stat-icon">✓</span>
                </div>
                <div class="seller-stat-number">{{ $lelangSelesai }}</div>
                <div class="seller-stat-note">Lelang yang telah berakhir</div>
            </div>

        </section>

        <section>

            <div class="seller-section-head">
                <div>
                    <div class="seller-section-overline">AUCTION MANAGEMENT</div>
                    <h2>Daftar Lelang</h2>
                    <p>Pantau penawaran dan kelola proses lelang produkmu.</p>
                </div>

                <div class="seller-count-pill">
                    {{ $totalLelang }} LELANG
                </div>
            </div>

            @if(session('success'))
                <div class="seller-alert seller-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="seller-alert seller-error">
                    {{ $errors->first() }}
                </div>
            @endif

            @forelse($auctions as $auction)

                <article class="seller-auction-card">

                    <div class="seller-auction-top">

                        <div>
                            <div class="seller-auction-index">
                                AUCTION / {{ str_pad($loop->iteration, 3, '0', STR_PAD_LEFT) }}
                            </div>

                            <h3>{{ $auction->product->title }}</h3>

                            @if($auction->closed_by === 'seller' && $auction->status === 'finished')
                                <span class="seller-auction-accepted">
                                    Ditutup melalui Terima Bid Sekarang
                                </span>
                            @endif
                        </div>

                        <span class="seller-auction-status {{ $auction->status === 'running' ? '' : 'grey' }}">
                            {{ $labels[$auction->status] ?? $auction->status }}
                        </span>

                    </div>

                    <div class="seller-auction-details">

                        <div class="seller-auction-detail">
                            <small>HARGA AWAL</small>
                            <strong>
                                Rp {{ number_format($auction->start_price, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="seller-auction-detail">
                            <small>BID TERTINGGI</small>
                            <strong>
                                {{ $auction->current_price !== null
                                    ? 'Rp '.number_format($auction->current_price, 0, ',', '.')
                                    : '-' }}
                            </strong>
                        </div>

                        <div class="seller-auction-detail">
                            <small>JUMLAH PENAWARAN</small>
                            <strong>{{ $auction->bids_count }} Bid</strong>
                        </div>

                    </div>

                    @if($auction->status === 'running')

                        <p class="seller-auction-info">
                            <strong>Waktu berakhir:</strong>
                            {{ $auction->ends_at->format('d M Y H:i') }}
                            ({{ $auction->ends_at->diffForHumans() }})
                        </p>

                    @elseif($auction->winner)

                        <p class="seller-auction-info">
                            <strong>Pemenang:</strong>
                            {{ \App\Models\Auction::maskName($auction->winner->name) }}
                        </p>

                    @endif

                    <div class="seller-auction-actions">

                        <a href="{{ route('auctions.show', $auction) }}"
                           class="seller-btn secondary">
                            Lihat Halaman Lelang →
                        </a>

                        @if($auction->status === 'running')

                            @if($auction->bids_count > 0)

                                <form action="{{ route('seller.auctions.accept', $auction) }}"
                                      method="POST"
                                      onsubmit="return confirm('Lelang akan ditutup dan barang dijual ke bid tertinggi saat ini. Lanjutkan?')">
                                    @csrf

                                    <button type="submit" class="seller-btn primary">
                                        Terima Bid Sekarang
                                    </button>
                                </form>

                            @else

                                <form action="{{ route('seller.auctions.cancel', $auction) }}"
                                      method="POST"
                                      onsubmit="return confirm('Batalkan lelang ini?')">
                                    @csrf

                                    <button type="submit" class="seller-btn warning">
                                        Batalkan Lelang
                                    </button>
                                </form>

                            @endif

                        @endif

                    </div>

                </article>

            @empty

                <div class="seller-empty">
                    <div class="seller-empty-icon">✧</div>
                    <h3>Belum Ada Lelang</h3>
                    <p>
                        Produk yang sudah lolos kurasi dapat dibuka menjadi lelang
                        melalui menu Produk Saya. Yuk, mulai lelang pertamamu!
                    </p>

                    <a href="{{ route('seller.products.index') }}"
                       class="seller-empty-link">
                        Buka Produk Saya →
                    </a>
                </div>

            @endforelse

        </section>

        <footer class="seller-footer">
            <span>THRIFTLOOP — SECOND LIFE, NEW STORY.</span>
            <span>SELLER SPACE © 2026</span>
        </footer>

    </main>
</div>
@endsection