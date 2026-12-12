```php
@extends('layouts.thrift')

@section('title', 'Lelang - ThriftLoop')

@section('content')

<style>
    .auction-page {
        color: #234B3B;
    }

    /* BAGIAN UTAMA */
    .auction-hero {
        position: relative;
        overflow: hidden;
        background: #234B3B;
        color: #F8F6F0;
        border-radius: 18px;
        padding: 55px 45px;
        margin-bottom: 38px;
        min-height: 280px;
        display: flex;
        align-items: center;
    }

    .auction-hero-content {
        position: relative;
        z-index: 2;
        max-width: 620px;
    }

    .auction-label {
        display: inline-block;
        font-size: 11px;
        letter-spacing: 3px;
        color: #C6D3C2;
        margin-bottom: 20px;
    }

    .auction-hero h1 {
        font-family: Georgia, serif;
        font-size: clamp(38px, 5vw, 62px);
        line-height: 1.1;
        font-weight: normal;
        margin: 0 0 18px;
    }

    .auction-hero h1 span {
        color: #B9C9B1;
        font-style: italic;
    }

    .auction-hero p {
        color: #D4DED1;
        font-size: 14px;
        line-height: 1.9;
        max-width: 480px;
        margin: 0;
    }

    .hero-decoration {
        position: absolute;
        width: 330px;
        height: 330px;
        border: 1px solid rgba(234,240,232,.25);
        border-radius: 50%;
        right: 60px;
        top: -25px;
    }

    .hero-decoration::before {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(234,240,232,.3);
        border-radius: 50%;
        top: 48px;
        left: 48px;
    }

    .hero-decoration::after {
        content: "";
        position: absolute;
        width: 130px;
        height: 130px;
        background: rgba(168,181,160,.18);
        border-radius: 50%;
        top: 98px;
        left: 98px;
    }

    /* JUDUL BAGIAN */
    .auction-section-title {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 15px;
        margin-bottom: 22px;
    }

    .auction-section-title h2 {
        font-family: Georgia, serif;
        font-size: 29px;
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

    /* DAFTAR LELANG */
    .auction-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 22px;
    }

    .auction-card {
        background: #FFFFFF;
        border: 1px solid #E8E8E0;
        border-radius: 15px;
        padding: 25px;
        transition: .3s ease;
        position: relative;
    }

    .auction-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(35,75,59,.10);
        border-color: #A8B5A0;
    }

    .card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 23px;
    }

    .live-label {
        color: #45634F;
        background: #EAF0E8;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 10px;
        letter-spacing: 1px;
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
        font-size: 22px;
        color: #C5CEC1;
    }

    .auction-card h3 {
        font-family: Georgia, serif;
        font-size: 23px;
        font-weight: normal;
        line-height: 1.35;
        margin: 0 0 13px;
        color: #234B3B;
    }

    .condition {
        color: #777F78;
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 22px;
    }

    .price-box {
        background: #F4F5EF;
        padding: 18px;
        border-radius: 10px;
        margin-bottom: 17px;
    }

    .price-box small {
        display: block;
        font-size: 11px;
        color: #777F78;
        margin-bottom: 8px;
    }

    .price-box strong {
        font-size: 23px;
        color: #234B3B;
        letter-spacing: -.5px;
    }

    .bid-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #777F78;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .auction-end {
        border-top: 1px solid #EAECE6;
        padding-top: 16px;
        margin-bottom: 19px;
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
        color: #FFFFFF !important;
        text-align: center;
        padding: 14px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        transition: .3s;
    }

    .auction-button:hover {
        background: #45634F;
    }

    /* TAMPILAN KOSONG */
    .auction-empty {
        background: #EAF0E8;
        border-radius: 16px;
        padding: 65px 25px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .empty-circle {
        width: 75px;
        height: 75px;
        border: 1px solid #A8B5A0;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 22px;
        font-family: Georgia, serif;
        font-size: 35px;
        color: #45634F;
    }

    .auction-empty h3 {
        font-family: Georgia, serif;
        font-weight: normal;
        font-size: 28px;
        margin: 0 0 12px;
    }

    .auction-empty p {
        color: #68746A;
        font-size: 13px;
        line-height: 1.8;
        max-width: 420px;
        margin: auto;
    }

    @media(max-width: 600px) {
        .auction-hero {
            padding: 40px 25px;
        }

        .hero-decoration {
            right: -180px;
            opacity: .6;
        }

        .auction-section-title {
            align-items: start;
            flex-direction: column;
        }

        .auction-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="auction-page">

    <section class="auction-hero">
        <div class="auction-hero-content">
            <div class="auction-label">
                THRIFTLOOP / PASAR FASHION PRELOVED
            </div>

            <h1>Temukan.<br><span>Tawar. Miliki.</span></h1>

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

                    <div class="auction-card">

                        <div class="card-top">
                            <div class="live-label">
                                <span class="live-dot"></span>
                                SEDANG BERLANGSUNG
                            </div>

                            <div class="card-number">TL.</div>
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

                    </div>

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

</div>

@endsection