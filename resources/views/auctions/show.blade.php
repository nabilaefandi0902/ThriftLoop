@extends('layouts.thrift')

@section('title', $auction->product->title.' - Lelang ThriftLoop')

@push('styles')
<style>
    .auction-detail-page {
        --forest: #1D4032;
        --forest-light: #315C48;
        --sage: #A8B5A0;
        --cream: #F7F5EE;
        --ink: #252B26;
        --muted: #858B82;
        --line: #E8E8DF;

        background: var(--cream);
        color: var(--ink);
        padding: 35px 0 65px;
        font-family: Arial, sans-serif;
    }

    .auction-detail-container {
        max-width: 1150px;
        width: calc(100% - 40px);
        margin: auto;
    }

    .auction-breadcrumb {
        color: var(--muted);
        font-size: 11px;
        letter-spacing: .5px;
        margin-bottom: 25px;
    }

    .auction-breadcrumb a {
        color: var(--forest);
        text-decoration: none;
    }

    .auction-hero {
        background: var(--forest);
        color: white;
        padding: 34px 38px;
        border-radius: 20px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
    }

    .auction-hero::before {
        content: "";
        position: absolute;
        width: 270px;
        height: 270px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        right: -60px;
        top: -160px;
    }

    .auction-hero small {
        color: #C5D6C4;
        font-size: 10px;
        letter-spacing: 2px;
        font-weight: bold;
    }

    .auction-hero h1 {
        font-family: Georgia, serif;
        font-weight: 400;
        font-size: clamp(27px, 4vw, 38px);
        margin: 13px 0 10px;
        position: relative;
        z-index: 1;
        overflow-wrap: anywhere;
    }

    .auction-hero p {
        color: #D5E0D5;
        font-size: 12px;
        line-height: 1.8;
        margin: 0;
    }

    .auction-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(300px, .85fr);
        gap: 23px;
        align-items: start;
    }

    .auction-card {
        background: white;
        border: 1px solid var(--line);
        border-radius: 17px;
        padding: 25px;
        box-shadow: 0 7px 24px rgba(29,64,50,.04);
    }

    .auction-section-label {
        color: #899487;
        font-size: 9px;
        letter-spacing: 2px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .auction-product-photo {
    width: 100%;
    max-height: 380px;
    border-radius: 13px;
    overflow: hidden;
    margin-bottom: 20px;
    background: #F4F5EF;
    border: 1px solid var(--line);
    display: flex;
    align-items: center;
    justify-content: center;
    }
    
    .auction-product-photo img {
    width: 100%;
    max-height: 380px;
    object-fit: contain;
    display: block;
    }
    
    .auction-product-photo-empty {
    padding: 45px 16px;
    color: #92998F;
    font-size: 12px;
    }


    .auction-product-title {
        color: var(--forest);
        font-family: Georgia, serif;
        font-weight: 400;
        font-size: 27px;
        margin: 0 0 15px;
        overflow-wrap: anywhere;
    }

    .auction-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 22px;
    }

    .auction-badge {
        padding: 8px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: bold;
    }

    .auction-badge.verified {
        background: #EAF0E8;
        color: #315E49;
    }

    .auction-badge.info {
        background: #F2EEDC;
        color: #897442;
    }

    .auction-description {
        color: #687168;
        font-size: 12px;
        line-height: 1.9;
        padding-bottom: 22px;
        border-bottom: 1px solid var(--line);
        margin-bottom: 20px;
    }

    .auction-product-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .auction-detail-item {
        background: #F7F7F1;
        border-radius: 11px;
        padding: 14px;
    }

    .auction-detail-item small {
        display: block;
        color: #92998F;
        font-size: 9px;
        margin-bottom: 8px;
    }

    .auction-detail-item strong {
        color: var(--forest);
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .auction-seller-info {
        margin-top: 18px;
        padding: 15px;
        background: #F8F9F5;
        border-radius: 11px;
        color: #737A71;
        font-size: 11px;
    }

    .auction-seller-info strong {
        color: var(--forest);
    }

    /* BID PANEL */
    .auction-bid-panel {
        position: sticky;
        top: 20px;
    }

    .auction-bid-heading {
        color: #899487;
        font-size: 9px;
        letter-spacing: 2px;
        font-weight: bold;
    }

    .auction-price {
        font-family: Georgia, serif;
        color: var(--forest);
        font-size: clamp(25px, 3vw, 34px);
        margin: 12px 0 22px;
        overflow-wrap: anywhere;
    }

    .auction-countdown-box {
        background: var(--forest);
        color: white;
        border-radius: 13px;
        padding: 17px;
        margin-bottom: 22px;
    }

    .auction-countdown-box small {
        display: block;
        color: #C5D6C4;
        font-size: 9px;
        letter-spacing: 1.5px;
        margin-bottom: 9px;
    }

    #countdown {
        font-size: 19px;
        font-weight: bold;
        line-height: 1.5;
    }

    .auction-form label {
        display: block;
        color: #465247;
        font-size: 11px;
        font-weight: bold;
        margin-bottom: 9px;
    }

    .auction-form input {
        width: 100%;
        box-sizing: border-box;
        padding: 13px;
        border: 1px solid #E1E5DD;
        border-radius: 9px;
        background: #FCFCF9;
        color: var(--ink);
        font-size: 13px;
        outline: none;
    }

    .auction-form input:focus {
        border-color: #78947C;
        box-shadow: 0 0 0 3px rgba(168,181,160,.17);
    }

    .auction-button-row {
        display: flex;
        gap: 9px;
        margin-top: 13px;
    }

    .auction-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        border: none;
        border-radius: 9px;
        padding: 12px 15px;
        font-size: 10px;
        font-weight: bold;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .auction-button.primary {
        background: var(--forest);
        color: white;
        flex: 1;
    }

    .auction-button.secondary {
        background: #EAF0E8;
        color: var(--forest);
    }

    .auction-button:hover {
        transform: translateY(-2px);
        opacity: .9;
    }

    .auction-result {
        background: #EAF0E8;
        color: var(--forest);
        border: 1px solid #D5E2D2;
        border-radius: 10px;
        padding: 13px;
        font-size: 11px;
        line-height: 1.7;
        margin-top: 15px;
    }

    .auction-owner-note {
        color: #687168;
        font-size: 11px;
        line-height: 1.8;
        margin-top: 17px;
    }

    .auction-owner-note a {
        color: var(--forest);
        font-weight: bold;
    }

    /* BID HISTORY */
    .auction-history {
        margin-top: 25px;
    }

    .auction-history-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 17px;
    }

    .auction-history-heading h2 {
        color: var(--forest);
        font-family: Georgia, serif;
        font-size: 25px;
        font-weight: 400;
        margin: 0;
    }

    .auction-history-heading span {
        color: var(--muted);
        font-size: 10px;
    }

    .auction-table-wrap {
        overflow-x: auto;
    }

    .auction-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 450px;
    }

    .auction-table th {
        text-align: left;
        padding: 13px 15px;
        background: #F5F6F0;
        color: #778276;
        font-size: 9px;
        letter-spacing: 1px;
    }

    .auction-table td {
        padding: 15px;
        border-bottom: 1px solid #EEEEEA;
        color: #596359;
        font-size: 11px;
    }

    .auction-table td:nth-child(2) {
        color: var(--forest);
        font-weight: bold;
    }

    .auction-empty {
        text-align: center;
        color: #92998F !important;
        padding: 25px !important;
    }

    .auction-footer {
        border-top: 1px solid var(--line);
        margin-top: 38px;
        padding-top: 18px;
        display: flex;
        justify-content: space-between;
        gap: 12px;
        color: #9A9F96;
        font-size: 9px;
        letter-spacing: .5px;
    }

    @media(max-width: 850px) {
        .auction-layout {
            grid-template-columns: 1fr;
        }

        .auction-bid-panel {
            position: static;
        }
    }

    @media(max-width: 600px) {
        .auction-detail-page {
            padding-top: 22px;
        }

        .auction-detail-container {
            width: calc(100% - 28px);
        }

        .auction-hero {
            padding: 27px 23px;
        }

        .auction-card {
            padding: 19px;
        }

        .auction-product-details {
            grid-template-columns: 1fr 1fr;
        }

        .auction-button-row {
            flex-direction: column;
        }

        .auction-button {
            width: 100%;
            box-sizing: border-box;
        }

        .auction-footer {
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')
@php($product = $auction->product)

<div class="auction-detail-page">
    <div class="auction-detail-container">

        <div class="auction-breadcrumb">
            <a href="{{ route('auctions.index') }}">LELANG</a>
            &nbsp;/&nbsp; DETAIL PRODUK
        </div>

        <section class="auction-hero">
            <small>THRIFTLOOP / DETAIL LELANG</small>
            <h1>{{ $product->title }}</h1>
            <p>Temukan barang pilihan dan berikan kesempatan untuk memiliki cerita baru.</p>
        </section>

        @if(session('success'))
            <div class="auction-result" style="margin-bottom:20px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background:#FFF0ED;color:#A04435;border:1px solid #F2D1CA;border-radius:10px;padding:14px;margin-bottom:20px;font-size:11px;">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="auction-layout">

            <section class="auction-card">

                <div class="auction-section-label">INFORMASI PRODUK</div>

                <div class="auction-product-photo">
                     @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}">
                    @else
                        <span class="auction-product-photo-empty">Tidak ada foto produk</span>
                    @endif
                </div>

                <h2 class="auction-product-title">{{ $product->title }}</h2>

                <div class="auction-badges">
                    <span class="auction-badge verified">✓ Terverifikasi</span>
                    <span class="auction-badge info">Lelang sedang berlangsung</span>
                </div>

                <div class="auction-description">
                    {{ $product->description ?: 'Tidak ada deskripsi produk.' }}
                </div>

                <div class="auction-product-details">

                    <div class="auction-detail-item">
                        <small>KONDISI BARANG</small>
                        <strong>{{ $product->condition_percentage }}%</strong>
                    </div>

                    <div class="auction-detail-item">
                        <small>UKURAN</small>
                        <strong>{{ $product->size_detail ?: '-' }}</strong>
                    </div>

                    <div class="auction-detail-item">
                        <small>HARGA AWAL</small>
                        <strong>Rp {{ number_format($auction->start_price, 0, ',', '.') }}</strong>
                    </div>

                    <div class="auction-detail-item">
                        <small>KELIPATAN BID</small>
                        <strong>Rp {{ number_format($auction->bid_increment, 0, ',', '.') }}</strong>
                    </div>

                </div>

                <div class="auction-seller-info">
                    Penjual: <strong>{{ $product->seller->name }}</strong>
                </div>

            </section>

            <aside class="auction-card auction-bid-panel">

                <div class="auction-bid-heading">PENAWARAN TERTINGGI</div>

                <div class="auction-price" id="current-price">
                    {{ $state['current_price'] !== null
                        ? 'Rp '.number_format($state['current_price'], 0, ',', '.')
                        : 'Belum ada bid' }}
                </div>

                <div class="auction-countdown-box">
                    <small>WAKTU TERSISA</small>
                    <div id="countdown">-</div>
                </div>

                <div id="result" class="auction-result" style="display:none;"></div>

                @if(auth()->user()->isBuyer())

                    <form action="{{ route('bids.store', $auction) }}"
                          method="POST"
                          id="bid-form"
                          class="auction-form">

                        @csrf

                        <label for="amount">
                            Nominal Penawaran
                        </label>

                        <input
                            type="number"
                            name="amount"
                            id="amount"
                            step="1"
                            min="{{ (int) $state['minimum_next_bid'] }}"
                            value="{{ old('amount', (int) $state['minimum_next_bid']) }}"
                            required
                        >

                        <p style="color:#92998F;font-size:10px;margin:9px 0 0;">
                            Minimal penawaran:
                            <strong id="min-bid">
                                Rp {{ number_format($state['minimum_next_bid'], 0, ',', '.') }}
                            </strong>
                        </p>

                        <div class="auction-button-row">
                            <button type="button"
                                    class="auction-button secondary"
                                    id="plus-one">
                                +1x Kelipatan
                            </button>

                            <button type="submit"
                                    class="auction-button primary"
                                    id="bid-button">
                                Pasang Bid →
                            </button>
                        </div>

                    </form>

                @elseif((int) $product->seller_id === (int) auth()->id())

                    <div class="auction-owner-note">
                        Ini adalah lelang milikmu. Kamu dapat mengelolanya melalui halaman
                        <a href="{{ route('seller.auctions.index') }}">Lelang Saya</a>.
                    </div>

                @endif

            </aside>

        </div>

        <section class="auction-card auction-history">

            <div class="auction-history-heading">
                <h2>Riwayat Penawaran</h2>
                <span>Data diperbarui otomatis</span>
            </div>

            <div class="auction-table-wrap">
                <table class="auction-table">
                    <thead>
                        <tr>
                            <th>PENAWAR</th>
                            <th>NOMINAL BID</th>
                            <th>WAKTU</th>
                        </tr>
                    </thead>

                    <tbody id="bid-history">
                        @forelse($state['bids'] as $bid)
                            <tr>
                                <td>{{ $bid['bidder'] }}</td>
                                <td>Rp {{ number_format($bid['amount'], 0, ',', '.') }}</td>
                                <td>{{ $bid['time'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="auction-empty">
                                    Belum ada penawaran. Jadilah yang pertama!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

        <footer class="auction-footer">
            <span>THRIFTLOOP — SECOND LIFE, NEW STORY.</span>
            <span>AUCTION DETAIL © 2026</span>
        </footer>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const statusUrl = @json(route('auctions.status', $auction));
    const increment = {{ (float) $auction->bid_increment }};
    let state = @json($state);
    let clockOffset = new Date(state.server_time) - new Date();

    const rupiah = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');
    const el = (id) => document.getElementById(id);

    function render() {
        el('current-price').textContent =
            state.current_price !== null
                ? rupiah(state.current_price)
                : 'Belum ada bid';

        if (el('min-bid')) {
            el('min-bid').textContent = rupiah(state.minimum_next_bid);
            el('amount').min = Math.ceil(state.minimum_next_bid);

            if (Number(el('amount').value) < state.minimum_next_bid) {
                el('amount').value = Math.ceil(state.minimum_next_bid);
            }
        }

        const history = el('bid-history');

        if (state.bids.length) {
            history.replaceChildren();

            state.bids.forEach(bid => {
                const row = document.createElement('tr');

                [bid.bidder, rupiah(bid.amount), bid.time].forEach(value => {
                    const cell = document.createElement('td');
                    cell.textContent = value;
                    row.appendChild(cell);
                });

                history.appendChild(row);
            });
        } else {
            history.innerHTML = `
                <tr>
                    <td colspan="3" class="auction-empty">
                        Belum ada penawaran. Jadilah yang pertama!
                    </td>
                </tr>
            `;
        }

        if (state.status !== 'running') {
            const labels = {
                finished: state.closed_by === 'seller'
                    ? 'Lelang ditutup penjual. Pemenang: ' + (state.winner ?? '-')
                    : 'Lelang selesai. Pemenang: ' + (state.winner ?? '-'),

                no_winner: 'Lelang berakhir tanpa penawaran.',
                cancelled: 'Lelang dibatalkan penjual.'
            };

            el('result').textContent =
                labels[state.status] ?? 'Lelang sudah berakhir.';

            el('result').style.display = 'block';
            el('countdown').textContent = 'Selesai';

            if (el('bid-form')) {
                el('bid-form').style.display = 'none';
            }
        }
    }

    function tick() {
        if (state.status !== 'running') return;

        const left = new Date(state.ends_at) -
            (new Date().getTime() + clockOffset);

        if (left <= 0) {
            el('countdown').textContent = 'Menunggu penutupan...';
            return;
        }

        const d = Math.floor(left / 86400000);
        const h = Math.floor(left / 3600000) % 24;
        const m = Math.floor(left / 60000) % 60;
        const s = Math.floor(left / 1000) % 60;

        el('countdown').textContent =
            (d ? d + ' hari ' : '') +
            `${h} jam ${m} menit ${s} detik`;
    }

    async function refresh() {
        try {
            const res = await fetch(statusUrl, {
                headers: { 'Accept': 'application/json' }
            });

            if (res.ok) {
                state = await res.json();
                clockOffset = new Date(state.server_time) - new Date();

                render();
                tick();
            }
        } catch (e) {
            // Jika koneksi terputus, halaman akan mencoba kembali.
        }
    }

    if (el('plus-one')) {
        el('plus-one').addEventListener('click', () => {
            const current =
                Number(el('amount').value) || state.minimum_next_bid;

            el('amount').value = Math.ceil(
                Math.max(current, state.minimum_next_bid) + increment
            );
        });
    }

    render();
    tick();

    setInterval(tick, 1000);
    setInterval(refresh, 3000);
</script>
@endpush