@extends('layouts.thrift')

@section('title', 'Tambah Produk - ThriftLoop')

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

    /* FORM */
    .seller-form-card {
        max-width: 850px;
        margin: 0 auto;
        background: white;
        border: 1px solid var(--line);
        border-radius: 19px;
        padding: 32px;
        box-shadow: 0 8px 25px rgba(29,64,50,.04);
    }

    .seller-form-heading {
        margin-bottom: 27px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--line);
    }

    .seller-form-heading small {
        color: #899487;
        font-size: 9px;
        letter-spacing: 2px;
        font-weight: bold;
    }

    .seller-form-heading h2 {
        font-family: Georgia, serif;
        font-weight: 400;
        font-size: 27px;
        color: var(--forest);
        margin: 9px 0 7px;
    }

    .seller-form-heading p {
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
        margin: 0;
    }

    .seller-form-section {
        margin-bottom: 27px;
    }

    .seller-form-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--forest);
        font-size: 12px;
        font-weight: bold;
        margin-bottom: 18px;
    }

    .seller-form-section-title span {
        width: 27px;
        height: 27px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: #EAF0E8;
        color: var(--forest);
        font-size: 13px;
    }

    .seller-form-group {
        margin-bottom: 19px;
    }

    .seller-form-group label {
        display: block;
        color: #465247;
        font-size: 11px;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .seller-required {
        color: #B45B4B;
    }

    .seller-input,
    .seller-textarea {
        display: block;
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #E1E5DD;
        border-radius: 10px;
        padding: 13px 14px;
        background: #FCFCF9;
        color: var(--ink);
        font-family: Arial, sans-serif;
        font-size: 12px;
        outline: none;
        transition: .2s ease;
    }

    .seller-input:focus,
    .seller-textarea:focus {
        border-color: #78947C;
        background: white;
        box-shadow: 0 0 0 3px rgba(168,181,160,.17);
    }

    .seller-input {
        min-height: 45px;
    }

    .seller-textarea {
        min-height: 115px;
        resize: vertical;
        line-height: 1.7;
    }

    .seller-input::placeholder,
    .seller-textarea::placeholder {
        color: #B0B5AC;
    }

    .seller-file-input {
        width: 100%;
        box-sizing: border-box;
        padding: 12px;
        border: 1px dashed #A8B5A0;
        border-radius: 10px;
        background: #F8FAF6;
        color: #687568;
        font-size: 11px;
        cursor: pointer;
    }

    .seller-file-input::file-selector-button {
        background: var(--forest);
        color: white;
        border: none;
        border-radius: 7px;
        padding: 9px 13px;
        margin-right: 12px;
        cursor: pointer;
        font-size: 10px;
    }

    .seller-file-note {
        color: #92998F;
        font-size: 10px;
        margin-top: 9px;
        line-height: 1.6;
    }

    .seller-form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 17px;
    }

    .seller-error {
        color: #B04438;
        font-size: 10px;
        margin-top: 7px;
    }

    .seller-form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 22px;
        border-top: 1px solid var(--line);
        margin-top: 10px;
    }

    .seller-back-button {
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

    .seller-back-button:hover {
        background: #F4F6F0;
        color: var(--forest);
    }

    .seller-submit-button {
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

    .seller-submit-button:hover {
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

        .seller-form-card {
            padding: 22px 17px;
        }

        .seller-form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .seller-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .seller-submit-button,
        .seller-back-button {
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
                THRIFTLOOP &nbsp;/&nbsp;
                <a href="{{ route('seller.products.index') }}"
                   style="color:inherit;text-decoration:none;">
                    PRODUK SAYA
                </a>
                &nbsp;/&nbsp;
                <span>TAMBAH PRODUK</span>
            </div>

            <div class="seller-top-tag">RUANG PENJUAL</div>
        </div>

        <section class="seller-hero">
            <div class="seller-hero-content">
                <div class="seller-hero-eyebrow">THRIFTLOOP / PRODUCT COLLECTION</div>
                <h1>Tambahkan Cerita<br>Baru ke Koleksimu.</h1>
                <p>
                    Isi informasi produk dengan lengkap dan jelas.
                    Setiap barang punya kesempatan untuk menemukan pemilik barunya.
                </p>
            </div>

            <div class="seller-hero-decoration">T</div>
        </section>

        @if(session('success'))
            <div style="background:#E4F0E4;color:#315E49;border:1px solid #C9DDC9;border-radius:12px;padding:14px 17px;font-size:12px;margin-bottom:20px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="seller-form-card">

            <div class="seller-form-heading">
                <small>FORMULIR PRODUK</small>
                <h2>Informasi Produk</h2>
                <p>
                    Lengkapi setiap bagian berikut untuk menambahkan
                    produk ke dalam koleksi ThriftLoop.
                </p>
            </div>

            <form action="{{ route('seller.products.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <section class="seller-form-section">

                    <div class="seller-form-section-title">
                        <span>01</span>
                        Informasi Dasar
                    </div>

                    <div class="seller-form-group">
                        <label for="title">
                            Nama Produk <span class="seller-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            class="seller-input"
                            value="{{ old('title') }}"
                            placeholder="Contoh: Celana Gajah Vintage"
                            required
                        >

                        @error('title')
                            <div class="seller-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="seller-form-group">
                        <label for="image">
                            Foto Produk <span class="seller-required">*</span>
                        </label>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            class="seller-file-input"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                        >

                        <div class="seller-file-note">
                            Pilih foto produk dari perangkatmu.
                            Format yang didukung JPG, JPEG, PNG, atau WEBP
                            dengan ukuran maksimal 2 MB.
                        </div>

                        @error('image')
                            <div class="seller-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="seller-form-group">
                        <label for="description">
                            Deskripsi Produk <span class="seller-required">*</span>
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            class="seller-textarea"
                            placeholder="Ceritakan kondisi, bahan, warna, dan detail produk..."
                            required
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <div class="seller-error">{{ $message }}</div>
                        @enderror
                    </div>

                </section>

                <section class="seller-form-section">

                    <div class="seller-form-section-title">
                        <span>02</span>
                        Informasi Harga
                    </div>

                    <div class="seller-form-row">

                        <div class="seller-form-group">
                            <label for="base_price">
                                Harga Awal (Rp) <span class="seller-required">*</span>
                            </label>

                            <input
                                type="number"
                                id="base_price"
                                name="base_price"
                                class="seller-input"
                                min="0"
                                step="0.01"
                                value="{{ old('base_price') }}"
                                placeholder="Contoh: 50000"
                                required
                            >

                            @error('base_price')
                                <div class="seller-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="seller-form-group">
                            <label for="min_price">
                                Harga Minimum (Rp) <span class="seller-required">*</span>
                            </label>

                            <input
                                type="number"
                                id="min_price"
                                name="min_price"
                                class="seller-input"
                                min="0"
                                step="0.01"
                                value="{{ old('min_price') }}"
                                placeholder="Contoh: 75000"
                                required
                            >

                            @error('min_price')
                                <div class="seller-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                </section>

                <section class="seller-form-section">

                    <div class="seller-form-section-title">
                        <span>03</span>
                        Kondisi dan Ukuran
                    </div>

                    <div class="seller-form-row">

                        <div class="seller-form-group">
                            <label for="condition_percentage">
                                Kondisi Barang (1–100%)
                                <span class="seller-required">*</span>
                            </label>

                            <input
                                type="number"
                                id="condition_percentage"
                                name="condition_percentage"
                                class="seller-input"
                                min="1"
                                max="100"
                                value="{{ old('condition_percentage') }}"
                                placeholder="Contoh: 90"
                                required
                            >

                            @error('condition_percentage')
                                <div class="seller-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="seller-form-group">
                            <label for="size_detail">
                                Detail Ukuran <span class="seller-required">*</span>
                            </label>

                            <input
                                type="text"
                                id="size_detail"
                                name="size_detail"
                                class="seller-input"
                                value="{{ old('size_detail') }}"
                                placeholder="Contoh: L, LD 100 cm"
                                required
                            >

                            @error('size_detail')
                                <div class="seller-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                </section>

                <div class="seller-form-actions">

                    <a href="{{ route('seller.products.index') }}"
                       class="seller-back-button">
                        ← Kembali ke Produk Saya
                    </a>

                    <button type="submit" class="seller-submit-button">
                        Simpan Produk <span>→</span>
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