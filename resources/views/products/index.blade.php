@extends('layouts.thrift')

@section('title', 'Produk Saya - ThriftLoop')

@php
    $totalProduk = $products->count();
    $produkTerverifikasi = $products->where('status', 'verified')->count();
    $produkDalamLelang = $products->where('status', 'bidding')->count();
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

    /* ALERTS */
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

    .seller-add-button {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: var(--forest);
        color: white !important;
        text-decoration: none;
        border-radius: 9px;
        padding: 12px 17px;
        font-size: 11px;
        font-weight: bold;
        transition: .2s ease;
        margin-bottom: 18px;
    }

    .seller-add-button:hover {
        background: var(--forest-light);
        transform: translateY(-2px);
    }

    /* PRODUCT GRID */
    .seller-product-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        align-items: stretch;
    }

    .seller-product-card {
        background: white;
        border: 1px solid var(--line);
        border-radius: 17px;
        padding: 17px;
        transition: .25s ease;
        overflow: hidden;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }

    .seller-product-card:hover {
        transform: translateY(-4px);
        border-color: #B5C5B2;
        box-shadow: 0 13px 30px rgba(29,64,50,.08);
    }

    .seller-product-image {
        width: 100%;
        height: 190px;
        object-fit: contain;
        background: #F7F7F1;
        border-radius: 12px;
        margin-bottom: 17px;
    }

    .seller-product-index {
        color: #A1A99D;
        font-size: 9px;
        letter-spacing: 1.5px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .seller-product-card h3 {
        font-family: Georgia, serif;
        font-size: 20px;
        font-weight: 400;
        color: var(--forest);
        margin: 0 0 8px;
        overflow-wrap: anywhere;
    }

    .seller-product-description {
        color: #737A71;
        font-size: 11px;
        line-height: 1.8;
        margin: 0 0 17px;
        overflow-wrap: anywhere;
    }

    .seller-product-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 9px;
        margin-bottom: 15px;
    }

    .seller-detail {
        background: #F7F7F1;
        border-radius: 10px;
        padding: 11px;
        min-width: 0;
    }

    .seller-detail small {
        display: block;
        color: #92998F;
        font-size: 9px;
        margin-bottom: 7px;
    }

    .seller-detail strong {
        color: var(--forest);
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .seller-product-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        border-top: 1px solid #EEEEEA;
        padding-top: 15px;
        margin-top: auto;
    }

    .seller-status {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 9px;
        font-weight: bold;
        background: #EAF0E8;
        color: #315E49;
    }

    .seller-status.pending {
        background: #F2EEDC;
        color: #897442;
    }

    .seller-status.rejected {
        background: #FCE8E6;
        color: #A04435;
    }

    .seller-product-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 15px;
    }

    .seller-action-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--forest);
        color: white !important;
        text-decoration: none;
        border-radius: 9px;
        padding: 11px 14px;
        font-size: 10px;
        font-weight: bold;
        transition: .2s ease;
    }

    .seller-action-button:hover {
        background: var(--forest-light);
        transform: translateY(-2px);
    }

    /* EMPTY */
    .seller-empty {
        background: white;
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 55px 20px;
        text-align: center;
        grid-column: 1 / -1;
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
        margin: 0 0 20px;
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

    /* TABLET */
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

        .seller-product-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    /* MOBILE */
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

        .seller-stats {
            grid-template-columns: 1fr;
        }

        .seller-product-grid {
            grid-template-columns: 1fr;
        }

        .seller-product-image {
            height: 230px;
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

        <a href="{{ route('seller.products.index') }}" class="seller-side-link active">
            <span class="seller-side-icon">▦</span>
            Produk Saya
        </a>

        <a href="{{ route('seller.auctions.index') }}" class="seller-side-link">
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
                THRIFTLOOP &nbsp;/&nbsp; <span>PRODUK SAYA</span>
            </div>
            <div class="seller-top-tag">RUANG PENJUAL</div>
        </div>

        <section class="seller-hero">
            <div class="seller-hero-content">
                <div class="seller-hero-eyebrow">THRIFTLOOP / SELLER SPACE</div>
                <h1>Setiap Barang,<br>Punya Cerita.</h1>
                <p>
                    Kelola koleksi thrift milikmu, pantau status kurasi,
                    dan siapkan produk terbaik untuk mendapatkan pemilik baru.
                </p>
            </div>
            <div class="seller-hero-decoration">T</div>
        </section>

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

        <section class="seller-stats">

            <div class="seller-stat">
                <div class="seller-stat-top">
                    <span class="seller-stat-title">Total Produk</span>
                    <span class="seller-stat-icon">▤</span>
                </div>
                <div class="seller-stat-number">{{ $totalProduk }}</div>
                <div class="seller-stat-note">Seluruh koleksi produkmu</div>
            </div>

            <div class="seller-stat">
                <div class="seller-stat-top">
                    <span class="seller-stat-title">Lolos Kurasi</span>
                    <span class="seller-stat-icon">✓</span>
                </div>
                <div class="seller-stat-number">{{ $produkTerverifikasi }}</div>
                <div class="seller-stat-note">Produk siap dibuka menjadi lelang</div>
            </div>

            <div class="seller-stat">
                <div class="seller-stat-top">
                    <span class="seller-stat-title">Dalam Lelang</span>
                    <span class="seller-stat-icon">◇</span>
                </div>
                <div class="seller-stat-number">{{ $produkDalamLelang }}</div>
                <div class="seller-stat-note">Produk yang sedang dilelang</div>
            </div>

        </section>

        <section>
            <div class="seller-section-head">
                <div>
                    <div class="seller-section-overline">PRODUCT MANAGEMENT</div>
                    <h2>Koleksi Produk</h2>
                    <p>Atur dan pantau semua produk yang kamu tawarkan.</p>
                </div>

                <div class="seller-count-pill">
                    {{ $totalProduk }} PRODUK
                </div>
            </div>

            <a href="{{ route('seller.products.create') }}" class="seller-add-button">
                + Tambah Produk
            </a>

            @if($products->isEmpty())
                <div class="seller-empty">
                    <div class="seller-empty-icon">✧</div>
                    <h3>Belum Ada Produk</h3>
                    <p>
                        Koleksi pertamamu belum ditambahkan.
                        Mulai tawarkan barang thrift terbaikmu di ThriftLoop.
                    </p>
                    <a href="{{ route('seller.products.create') }}"
                       class="seller-add-button">
                        + Tambah Produk
                    </a>
                </div>
            @else
                <div class="seller-product-grid">

                    @foreach($products as $product)

                        <article class="seller-product-card">

                            {{-- GAMBAR PRODUK --}}
                            @if(str_contains(strtolower($product->title), 'kemeja'))
                                <img
                                    src="{{ asset('images/kemeja.jpg') }}"
                                    alt="Kemeja"
                                    class="seller-product-image"
                                >
                            @elseif(str_contains(strtolower($product->title), 'celana gajah'))
                                <img
                                    src="{{ asset('images/celana_gajah.jpg') }}"
                                    alt="Celana Gajah"
                                    class="seller-product-image"
                                >
                            @else
                                <img
                                    src="{{ asset('images/jaket_levis.jpg') }}"
                                    alt="Jaket Levi's Vintage"
                                    class="seller-product-image"
                                >
                            @endif

                            <div class="seller-product-index">
                                ITEM / {{ str_pad($loop->iteration, 3, '0', STR_PAD_LEFT) }}
                            </div>

                            <h3>{{ $product->title }}</h3>

                            <p class="seller-product-description">
                                {{ $product->description ?: 'Tidak ada deskripsi produk.' }}
                            </p>

                            <div class="seller-product-details">

                                <div class="seller-detail">
                                    <small>HARGA AWAL</small>
                                    <strong>
                                        Rp {{ number_format($product->base_price, 0, ',', '.') }}
                                    </strong>
                                </div>

                                <div class="seller-detail">
                                    <small>HARGA MINIMUM</small>
                                    <strong>
                                        Rp {{ number_format($product->min_price, 0, ',', '.') }}
                                    </strong>
                                </div>

                                <div class="seller-detail">
                                    <small>KONDISI</small>
                                    <strong>{{ $product->condition_percentage }}%</strong>
                                </div>

                                <div class="seller-detail">
                                    <small>UKURAN</small>
                                    <strong>{{ $product->size_detail ?: '-' }}</strong>
                                </div>

                            </div>

                            <div class="seller-product-bottom">
                                <span class="seller-status
                                    {{ $product->status === 'pending' ? 'pending' : '' }}
                                    {{ $product->status === 'rejected' ? 'rejected' : '' }}">
                                    {{ str_replace('_', ' ', ucfirst($product->status)) }}
                                </span>
                            </div>

                            @if($product->status === 'verified')
                                <div class="seller-product-actions">
                                    <a href="{{ route('seller.auctions.create', $product) }}"
                                       class="seller-action-button">
                                        Buka Lelang <span>→</span>
                                    </a>
                                </div>
                            @elseif($product->status === 'bidding')
                                <div class="seller-product-actions">
                                    <a href="{{ route('seller.auctions.index') }}"
                                       class="seller-action-button">
                                        Lihat Lelang <span>→</span>
                                    </a>
                                </div>
                            @endif

                        </article>

                    @endforeach

                </div>
            @endif

        </section>

        <footer class="seller-footer">
            <span>THRIFTLOOP — SECOND LIFE, NEW STORY.</span>
            <span>SELLER SPACE © 2026</span>
        </footer>

    </main>
</div>
@endsection