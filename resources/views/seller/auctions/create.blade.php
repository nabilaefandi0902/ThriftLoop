@extends('layouts.thrift')

@section('title', 'Buka Lelang - ThriftLoop')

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
        color: white;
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
        margin-bottom: 30px;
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

    /* PRODUCT INFO */
    .auction-product-info {
        background: #E8EDE4;
        border: 1px solid #D8E2D5;
        border-radius: 15px;
        padding: 20px 23px;
        margin-bottom: 23px;
    }

    .auction-product-label {
        color: #788875;
        font-size: 9px;
        font-weight: bold;
        letter-spacing: 2px;
        margin-bottom: 9px;
    }

    .auction-product-info h3 {
        font-family: Georgia, serif;
        font-weight: 400;
        font-size: 22px;
        color: var(--forest);
        margin: 0 0 10px;
    }

    .auction-product-info p {
        color: #667365;
        font-size: 11px;
        line-height: 1.8;
        margin: 5px 0;
    }

    .auction-product-badge {
        display: inline-block;
        background: white;
        color: #315E49;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: bold;
        margin-top: 8px;
    }

    /* FORM CARD */
    .auction-form-card {
        max-width: 850px;
        margin: 0 auto;
        background: white;
        border: 1px solid var(--line);
        border-radius: 19px;
        padding: 32px;
        box-shadow: 0 8px 25px rgba(29,64,50,.04);
    }

    .auction-form-heading {
        margin-bottom: 27px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--line);
    }

    .auction-form-heading small {
        color: #899487;
        font-size: 9px;
        letter-spacing: 2px;
        font-weight: bold;
    }

    .auction-form-heading h2 {
        font-family: Georgia, serif;
        font-weight: 400;
        font-size: 27px;
        color: var(--forest);
        margin: 9px 0 7px;
    }

    .auction-form-heading p {
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
        margin: 0;
    }

    .auction-form-group {
        margin-bottom: 22px;
    }

    .auction-form-group label {
        display: block;
        color: #465247;
        font-size: 11px;
        font-weight: bold;
        margin-bottom: 9px;
    }

    .auction-required {
        color: #B45B4B;
    }

    .auction-input,
    .auction-select {
        width: 100%;
        box-sizing: border-box;
        min-height: 47px;
        border: 1px solid #E1E5DD;
        border-radius: 10px;
        padding: 12px 14px;
        background: #FCFCF9;
        color: var(--ink);
        font-family: Arial, sans-serif;
        font-size: 12px;
        outline: none;
        transition: .2s ease;
    }

    .auction-input:focus,
    .auction-select:focus {
        border-color: #78947C;
        background: white;
        box-shadow: 0 0 0 3px rgba(168,181,160,.17);
    }

    .auction-input-note {
        color: #92998F;
        font-size: 10px;
        line-height: 1.7;
        margin-top: 8px;
    }

    .auction-error {
        color: #B04438;
        font-size: 10px;
        margin-top: 7px;
    }

    .auction-note {
        display: flex;
        gap: 12px;
        background: #F6F5EC;
        border: 1px solid #EAE7D9;
        border-radius: 12px;
        padding: 16px;
        margin: 25px 0;
    }

    .auction-note-icon {
        color: #8C825E;
        font-size: 19px;
        flex-shrink: 0;
    }

    .auction-note strong {
        display: block;
        color: #766D4D;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .auction-note p {
        color: #89836B;
        font-size: 10px;
        line-height: 1.8;
        margin: 0;
    }

    .auction-form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 22px;
        border-top: 1px solid var(--line);
    }

    .auction-back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: #647365;
        font-size: 11px;
        font-weight: bold;
        padding: 12px 15px;
        border: 1px solid var(--line);
        border-radius: 9px;
        transition: .2s ease;
    }

    .auction-back-button:hover {
        background: #F4F6F0;
        color: var(--forest);
    }

    .auction-submit-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        background: var(--forest);
        color: white;
        border: none;
        border-radius: 9px;
        padding: 13px 22px;
        font-size: 11px;
        font-weight: bold;
        cursor: pointer;
        transition: .2s ease;
    }

    .auction-submit-button:hover {
        background: var(--forest-light);
        transform: translateY(-2px);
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

    /* RESPONSIVE */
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
            box-sizing: border-box;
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

        .auction-form-card {
            padding: 22px 17px;
        }

        .auction-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .auction-submit-button,
        .auction-back-button {
            justify-content: center;
            width: 100%;
            box-sizing: border-box;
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
                THRIFTLOOP &nbsp;/&nbsp;
                <a href="{{ route('seller.products.index') }}"
                   style="color:inherit;text-decoration:none;">
                    PRODUK SAYA
                </a>
                &nbsp;/&nbsp;
                <span>BUKA LELANG</span>
            </div>

            <div class="seller-top-tag">RUANG PENJUAL</div>
        </div>

        <section class="seller-hero">
            <div class="seller-hero-content">
                <div class="seller-hero-eyebrow">THRIFTLOOP / AUCTION MANAGEMENT</div>
                <h1>Saatnya Barangmu<br>Menemukan Pemilik Baru.</h1>
                <p>
                    Atur harga awal dan durasi lelang.
                    Persiapkan produk terbaikmu untuk mulai bersaing mendapatkan penawaran.
                </p>
            </div>

            <div class="seller-hero-decoration">T</div>
        </section>

        <div class="auction-product-info">
            <div class="auction-product-label">PRODUK YANG AKAN DILELANG</div>

            <h3>{{ $product->title }}</h3>

            <p>{{ $product->description ?: 'Tidak ada deskripsi produk.' }}</p>

            <p>
                Kondisi: {{ $product->condition_percentage }}%
                &nbsp; | &nbsp;
                Ukuran: {{ $product->size_detail }}
            </p>

            <span class="auction-product-badge">✓ Produk Terverifikasi</span>
        </div>

        <div class="auction-form-card">

            <div class="auction-form-heading">
                <small>PENGATURAN LELANG</small>
                <h2>Atur Lelang Produk</h2>
                <p>
                    Tentukan harga awal, kelipatan penawaran, dan
                    durasi lelang sebelum produk mulai ditawarkan.
                </p>
            </div>

            <form action="{{ route('seller.auctions.store', $product) }}"
                  method="POST">

                @csrf

                <div class="auction-form-group">
                    <label for="start_price">
                        Harga Awal (Rp) <span class="auction-required">*</span>
                    </label>

                    <input
                        type="number"
                        name="start_price"
                        id="start_price"
                        class="auction-input"
                        min="{{ $minStartPrice }}"
                        step="1"
                        value="{{ old('start_price', (int) max($minStartPrice, $product->base_price)) }}"
                        required
                    >

                    <div class="auction-input-note">
                        Harga awal minimal Rp {{ number_format($minStartPrice, 0, ',', '.') }}.
                    </div>

                    @error('start_price')
                        <div class="auction-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auction-form-group">
                    <label for="bid_increment">
                        Kelipatan Bid (Rp) <span class="auction-required">*</span>
                    </label>

                    <input
                        type="number"
                        name="bid_increment"
                        id="bid_increment"
                        class="auction-input"
                        min="{{ $minIncrement }}"
                        step="1"
                        value="{{ old('bid_increment', 5000) }}"
                        required
                    >

                    <div class="auction-input-note">
                        Kelipatan bid minimal Rp {{ number_format($minIncrement, 0, ',', '.') }}.
                    </div>

                    @error('bid_increment')
                        <div class="auction-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auction-form-group">
                    <label for="duration_days">
                        Durasi Lelang <span class="auction-required">*</span>
                    </label>

                    <select
                        name="duration_days"
                        id="duration_days"
                        class="auction-select"
                        required
                    >
                        @foreach ($durations as $days)
                            <option
                                value="{{ $days }}"
                                {{ (int) old('duration_days', 3) === (int) $days ? 'selected' : '' }}
                            >
                                {{ $days }} hari
                            </option>
                        @endforeach
                    </select>

                    @error('duration_days')
                        <div class="auction-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auction-note">
                    <div class="auction-note-icon">ⓘ</div>
                    <div>
                        <strong>Informasi Penting</strong>
                        <p>
                            Bid yang masuk di 5 menit terakhir akan memperpanjang
                            lelang selama 5 menit. Setelah ada bid, kamu bisa
                            menutup lelang lebih awal melalui tombol
                            "Terima Bid Sekarang".
                        </p>
                    </div>
                </div>

                <div class="auction-form-actions">

                    <a href="{{ route('seller.products.index') }}"
                       class="auction-back-button">
                        ← Kembali ke Produk Saya
                    </a>

                    <button type="submit" class="auction-submit-button">
                        Mulai Lelang <span>→</span>
                    </button>

                </div>

            </form>

        </div>

        <footer class="seller-footer">
            <span>THRIFTLOOP — SECOND LIFE, NEW STORY.</span>
            <span>SELLER SPACE © 2026</span>
        </footer>

    </main>
</div>
@endsection