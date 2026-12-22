@extends('layouts.thrift')

@section('title', 'Dashboard Admin - ThriftLoop')

@push('styles')
<style>
    body:has(.admin-dashboard) nav {
        display: none !important;
    }

    .admin-dashboard {
        --forest: #1D4032;
        --forest-light: #315C48;
        --sage: #A8B5A0;
        --cream: #F7F5EE;
        --ink: #252B26;
        --muted: #858B82;
        --line: #E8E8DF;

        display: flex;
        min-height: 850px;
        background: var(--cream);
        margin: -1px;
        color: var(--ink);
        font-family: Arial, sans-serif;
    }

    /* SIDEBAR */
    .admin-sidebar {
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

    .admin-sidebar::after {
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

    .brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0 8px 35px;
        border-bottom: 1px solid rgba(255,255,255,.13);
    }

    .brand-mark {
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

    .brand-name {
        font-family: Georgia, serif;
        font-size: 21px;
        letter-spacing: .3px;
    }

    .brand-caption {
        display: block;
        color: #B8C9BA;
        font-size: 9px;
        letter-spacing: 2px;
        margin-top: 5px;
    }

    .side-label {
        color: #9FB4A2;
        font-size: 9px;
        letter-spacing: 2px;
        font-weight: bold;
        padding: 29px 10px 13px;
    }

    .side-link {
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

    .side-link:hover,
    .side-link.active {
        background: rgba(255,255,255,.13);
        color: #fff;
    }

    .side-icon {
        width: 22px;
        text-align: center;
        font-size: 17px;
    }

    .sidebar-bottom {
        margin-top: auto;
        padding-top: 25px;
        position: relative;
        z-index: 1;
    }

    .admin-profile {
        background: rgba(255,255,255,.09);
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 14px;
        padding: 15px 12px;
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .profile-avatar {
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

    .profile-info strong {
        display: block;
        font-size: 11px;
        color: white;
    }

    .profile-info small {
        color: #B9C9BA;
        font-size: 10px;
        display: block;
        margin-top: 4px;
    }

    .logout-button {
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

    .logout-button:hover {
        background: rgba(255,255,255,.13);
        color: white;
    }

    .logout-button span {
        font-size: 18px;
    }

    /* MAIN CONTENT */
    .admin-main {
        flex: 1;
        min-width: 0;
        padding: 35px 42px 65px;
    }

    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 34px;
        gap: 15px;
    }

    .breadcrumb {
        color: var(--muted);
        font-size: 11px;
        letter-spacing: .5px;
    }

    .breadcrumb span {
        color: var(--forest);
        font-weight: bold;
    }

    .top-date {
        color: var(--muted);
        font-size: 11px;
        border: 1px solid var(--line);
        background: white;
        border-radius: 30px;
        padding: 10px 15px;
    }

    /* HERO */
    .welcome-panel {
        background: var(--forest);
        border-radius: 22px;
        padding: 38px 40px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 27px;
    }

    .welcome-panel::before {
        content: "";
        position: absolute;
        width: 310px;
        height: 310px;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%;
        right: -80px;
        top: -190px;
    }

    .welcome-panel::after {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 50%;
        right: 45px;
        bottom: -145px;
    }

    .welcome-content {
        position: relative;
        z-index: 1;
        max-width: 600px;
    }

    .welcome-eyebrow {
        color: #C5D6C4;
        font-size: 10px;
        letter-spacing: 2.5px;
        font-weight: bold;
        margin-bottom: 17px;
    }

    .welcome-panel h1 {
        font-family: Georgia, serif;
        font-weight: 400;
        font-size: clamp(30px, 3.5vw, 43px);
        line-height: 1.15;
        margin: 0 0 13px;
    }

    .welcome-panel p {
        color: #D5E0D5;
        font-size: 12px;
        line-height: 1.9;
        max-width: 450px;
        margin: 0;
    }

    .welcome-decoration {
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

    /* STATISTICS */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 43px;
    }

    .stat-card {
        border-radius: 17px;
        padding: 22px;
        min-height: 135px;
        position: relative;
        overflow: hidden;
    }

    .stat-card:first-child {
        background: #E4EBDD;
    }

    .stat-card:nth-child(2) {
        background: #fff;
        border: 1px solid var(--line);
    }

    .stat-card:nth-child(3) {
        background: #EAE7D9;
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-title {
        font-size: 11px;
        color: #677267;
    }

    .stat-symbol {
        font-size: 20px;
        color: var(--forest-light);
    }

    .stat-number {
        font-family: Georgia, serif;
        font-size: 37px;
        color: var(--forest);
        margin-top: 18px;
        line-height: 1;
    }

    .stat-note {
        font-size: 10px;
        color: #828B80;
        margin-top: 8px;
    }

    /* SECTION */
    .section-head {
        display: flex;
        justify-content: space-between;
        align-items: end;
        margin-bottom: 20px;
        gap: 15px;
    }

    .section-overline {
        color: #899487;
        font-size: 9px;
        letter-spacing: 2px;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .section-head h2 {
        font-family: Georgia, serif;
        font-size: 29px;
        font-weight: 400;
        color: var(--forest);
        margin: 0;
    }

    .section-head p {
        color: var(--muted);
        font-size: 11px;
        margin: 7px 0 0;
    }

    .count-pill {
        background: var(--forest);
        color: white;
        border-radius: 30px;
        padding: 10px 15px;
        font-size: 10px;
        white-space: nowrap;
    }

    /* ALERT */
    .alert-success,
    .alert-error {
        border-radius: 12px;
        padding: 14px 17px;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .alert-success {
        background: #E4F0E4;
        color: #315E49;
        border: 1px solid #C9DDC9;
    }

    .alert-error {
        background: #FFF0ED;
        color: #A04435;
        border: 1px solid #F2D1CA;
    }

    .alert-error ul {
        margin: 7px 0 0;
        padding-left: 20px;
    }

    /* PRODUCT CARDS */
    .product-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .product-card {
        background: white;
        border: 1px solid var(--line);
        border-radius: 17px;
        padding: 22px;
        transition: .25s ease;
        position: relative;
        overflow: hidden;
    }

    .product-card:hover {
        transform: translateY(-4px);
        border-color: #B5C5B2;
        box-shadow: 0 13px 30px rgba(29,64,50,.08);
    }

    .product-card::before {
        content: "";
        position: absolute;
        width: 4px;
        height: 55px;
        background: var(--sage);
        left: 0;
        top: 24px;
        border-radius: 0 5px 5px 0;
    }

    .product-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 19px;
    }

    .product-thumb {
        width: 100%;
        height: 190px;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 16px;
        background: #F2F3EC;
        border: 1px solid var(--line);
        display: grid;
        place-items: center;
    }

    .product-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .product-thumb-empty {
        color: #92998F;
        font-size: 11px;
        letter-spacing: .5px;
    }

    .product-index {
        font-size: 9px;
        color: #A1A99D;
        letter-spacing: 1.5px;
        font-weight: bold;
    }

    .status-pill {
        background: #F2EEDC;
        color: #897442;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 9px;
        font-weight: bold;
        letter-spacing: .5px;
    }

    .product-card h3 {
        font-family: Georgia, serif;
        font-size: 22px;
        font-weight: 400;
        color: var(--forest);
        margin: 0 0 7px;
        overflow-wrap: anywhere;
    }

    .seller-label {
        color: #92998F;
        font-size: 10px;
        margin-bottom: 17px;
    }

    .seller-label strong {
        color: #536653;
        font-weight: 600;
    }

    .product-description {
        color: #737A71;
        font-size: 11px;
        line-height: 1.8;
        margin: 0 0 20px;
        min-height: 40px;
    }

    .price-panel {
        background: #F7F7F1;
        border-radius: 12px;
        padding: 15px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .price-item small {
        display: block;
        font-size: 9px;
        color: #92998F;
        margin-bottom: 7px;
    }

    .price-item strong {
        color: var(--forest);
        font-size: 13px;
    }

    .product-tags {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
        margin-top: 14px;
    }

    .product-tags span {
        background: #EAF0E8;
        color: #536D56;
        border-radius: 7px;
        padding: 7px 10px;
        font-size: 9px;
    }

    .product-footer {
        border-top: 1px solid #EEEEEA;
        margin-top: 19px;
        padding-top: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .review-caption {
        font-size: 9px;
        color: #9AA095;
    }

    .review-button {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: var(--forest);
        color: white !important;
        text-decoration: none;
        border-radius: 9px;
        padding: 11px 15px;
        font-size: 10px;
        font-weight: bold;
        transition: .2s ease;
    }

    .review-button:hover {
        background: var(--forest-light);
        transform: translateY(-2px);
    }

    .review-button span {
        font-size: 15px;
    }

    /* EMPTY STATE */
    .empty-state {
        background: white;
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 55px 20px;
        text-align: center;
    }

    .empty-symbol {
        font-family: Georgia, serif;
        font-size: 45px;
        color: #8DA18A;
        margin-bottom: 13px;
    }

    .empty-state h3 {
        font-family: Georgia, serif;
        color: var(--forest);
        font-weight: 400;
        font-size: 24px;
        margin: 0 0 10px;
    }

    .empty-state p {
        font-size: 11px;
        color: #92998F;
        margin: 0;
    }

    .admin-footer {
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
        .admin-main {
            padding: 28px 25px 50px;
        }

        .admin-sidebar {
            width: 215px;
        }

        .welcome-decoration {
            right: 25px;
            width: 100px;
            height: 100px;
        }
    }

    @media(max-width: 760px) {
        .admin-dashboard {
            flex-direction: column;
        }

        .admin-sidebar {
            width: 100%;
            padding: 18px;
        }

        .brand {
            padding-bottom: 15px;
        }

        .side-label {
            padding-top: 16px;
        }

        .sidebar-bottom {
            margin-top: 12px;
            padding-top: 10px;
        }

        .admin-main {
            padding: 23px 16px 40px;
        }

        .welcome-panel {
            padding: 28px 24px;
        }

        .welcome-decoration {
            display: none;
        }

        .stats-grid,
        .product-list {
            grid-template-columns: 1fr;
        }

        .section-head {
            align-items: start;
            flex-direction: column;
        }

        .admin-footer {
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-dashboard">

    <aside class="admin-sidebar">

        <div class="brand">
            <div class="brand-mark">T</div>
            <div>
                <div class="brand-name">ThriftLoop</div>
                <span class="brand-caption">SECOND LIFE, NEW STORY</span>
            </div>
        </div>

        <div class="side-label">MENU UTAMA</div>

        <a href="{{ route('admin.curation.index') }}" class="side-link active">
            <span class="side-icon">▦</span>
            Dashboard
        </a>

        <a href="{{ route('admin.curation.index') }}" class="side-link">
            <span class="side-icon">◇</span>
            Kurasi Produk
        </a>

        <div class="side-label">AKUN</div>

        <div class="admin-profile">
            <div class="profile-avatar">A</div>
            <div class="profile-info">
                <strong>Administrator</strong>
                <small>Pengelola ThriftLoop</small>
            </div>
        </div>

        <div class="sidebar-bottom">

            <div class="side-label">AKSES AKUN</div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    <span>↪</span>
                    Keluar dari Akun
                </button>
            </form>

            <div class="side-label">THRIFTLOOP © 2026</div>

        </div>
    </aside>

    <main class="admin-main">

        <div class="topbar">
            <div class="breadcrumb">
                THRIFTLOOP &nbsp;/&nbsp; <span>DASHBOARD ADMIN</span>
            </div>
            <div class="top-date">RUANG ADMIN</div>
        </div>

        <section class="welcome-panel">
            <div class="welcome-content">
                <div class="welcome-eyebrow">
                    ADMINISTRATION / PRODUCT CURATION
                </div>

                <h1>Selamat Datang,<br>Administrator.</h1>

                <p>
                    Kelola dan tinjau setiap produk yang diajukan penjual.
                    Jaga kualitas setiap cerita baru yang hadir di ThriftLoop.
                </p>
            </div>

            <div class="welcome-decoration">T</div>
        </section>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <strong>Ada kesalahan:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-title">Menunggu Kurasi</span>
                    <span class="stat-symbol">◇</span>
                </div>
                <div class="stat-number">{{ $products->count() }}</div>
                <div class="stat-note">Produk yang perlu diperiksa</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-title">Daftar Produk</span>
                    <span class="stat-symbol">▤</span>
                </div>
                <div class="stat-number">{{ $products->count() }}</div>
                <div class="stat-note">Produk dalam daftar kurasi</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-title">Perlu Ditinjau</span>
                    <span class="stat-symbol">⌕</span>
                </div>
                <div class="stat-number">{{ $products->count() }}</div>
                <div class="stat-note">Menunggu keputusan Admin</div>
            </div>

        </section>

        <section>
            <div class="section-head">
                <div>
                    <div class="section-overline">PRODUCT MANAGEMENT</div>
                    <h2>Kurasi Produk</h2>
                    <p>Tinjau detail dan kelayakan setiap produk yang diajukan.</p>
                </div>

                <div class="count-pill">
                    {{ $products->count() }} PRODUK
                </div>
            </div>

            @if($products->count() > 0)

                <div class="product-list">

                    @foreach($products as $product)

                        <article class="product-card">

                            <div class="product-card-top">
                                <span class="product-index">
                                    ITEM / {{ str_pad($loop->iteration, 3, '0', STR_PAD_LEFT) }}
                                </span>

                                <span class="status-pill">
                                    {{ $product->status }}
                                </span>
                            </div>

                            <div class="product-thumb">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}">
                                @else
                                    <span class="product-thumb-empty">Tidak ada foto produk</span>
                                @endif
                            </div>

                            <h3>{{ $product->title }}</h3>

                            <div class="seller-label">
                                DIAJUKAN OLEH
                                <strong>{{ $product->seller->name ?? '-' }}</strong>
                            </div>

                            <p class="product-description">
                                {{ $product->description ?: 'Tidak ada deskripsi produk.' }}
                            </p>

                            <div class="price-panel">
                                <div class="price-item">
                                    <small>HARGA AWAL</small>
                                    <strong>
                                        Rp {{ number_format($product->base_price, 0, ',', '.') }}
                                    </strong>
                                </div>

                                <div class="price-item">
                                    <small>HARGA MINIMUM</small>
                                    <strong>
                                        Rp {{ number_format($product->min_price, 0, ',', '.') }}
                                    </strong>
                                </div>
                            </div>

                            <div class="product-tags">
                                <span>
                                    Kondisi {{ $product->condition_percentage }}%
                                </span>

                                <span>
                                    Ukuran: {{ $product->size_detail ?: '-' }}
                                </span>
                            </div>

                            <div class="product-footer">
                                <span class="review-caption">
                                    TINJAU KELAYAKAN PRODUK
                                </span>

                                <a href="{{ route('admin.curation.show', $product->id) }}"
                                   class="review-button">
                                    Periksa Produk <span>→</span>
                                </a>
                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="empty-state">
                    <div class="empty-symbol">✧</div>
                    <h3>Belum Ada Produk untuk Dikurasi</h3>
                    <p>Produk yang diajukan penjual akan muncul di bagian ini.</p>
                </div>

            @endif
        </section>

        <footer class="admin-footer">
            <span>THRIFTLOOP — SECOND LIFE, NEW STORY.</span>
            <span>ADMINISTRATION PANEL © 2026</span>
        </footer>

    </main>
</div>
@endsection
