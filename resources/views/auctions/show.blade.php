@extends('layouts.thrift')

@section('title', $auction->product->title.' - Lelang ThriftLoop')

@section('content')
    @php($product = $auction->product)

    <h2>{{ $product->title }}</h2>
    <span class="badge green">Terverifikasi</span>
    <span class="badge grey">Penjual dapat menutup lelang lebih awal</span>

    <div class="row" style="margin-top:20px">
        <div>
            <p>{{ $product->description }}</p>
            <p>Kondisi: {{ $product->condition_percentage }}%</p>
            <p>Ukuran: {{ $product->size_detail }}</p>
            <p class="muted">Penjual: {{ $product->seller->name }}</p>
            <p class="muted">
                Harga awal Rp {{ number_format($auction->start_price, 0, ',', '.') }} ·
                Kelipatan Rp {{ number_format($auction->bid_increment, 0, ',', '.') }}
            </p>
        </div>

        <div class="card" style="margin-top:0">
            <div class="muted">Bid tertinggi</div>
            <div class="price" id="current-price">
                {{ $state['current_price'] !== null ? 'Rp '.number_format($state['current_price'], 0, ',', '.') : 'Belum ada bid' }}
            </div>

            <p class="muted" style="margin-bottom:4px">Sisa waktu</p>
            <div id="countdown" style="font-size:20px;font-weight:bold">-</div>

            <div id="result" class="success" style="display:none;margin-top:12px"></div>

            @if (auth()->user()->isBuyer())
                <form action="{{ route('bids.store', $auction) }}" method="POST" id="bid-form" style="margin-top:12px">
                    @csrf
                    <label for="amount">
                        Nominal bid (minimal <span id="min-bid">Rp {{ number_format($state['minimum_next_bid'], 0, ',', '.') }}</span>)
                    </label>
                    <input type="number" name="amount" id="amount" step="1"
                           min="{{ (int) $state['minimum_next_bid'] }}"
                           value="{{ old('amount', (int) $state['minimum_next_bid']) }}" required>
                    <div style="margin-top:10px;display:flex;gap:8px">
                        <button type="button" class="btn secondary" id="plus-one">+1x kelipatan</button>
                        <button type="submit" class="btn" id="bid-button">Pasang Bid</button>
                    </div>
                </form>
            @elseif ((int) $product->seller_id === (int) auth()->id())
                <p class="muted" style="margin-top:12px">
                    Ini lelang milikmu. Kelola dari menu <a href="{{ route('seller.auctions.index') }}">Lelang Saya</a>.
                </p>
            @endif
        </div>
    </div>

    <h3>Riwayat Bid</h3>
    <table>
        <thead><tr><th>Bidder</th><th>Nominal</th><th>Waktu</th></tr></thead>
        <tbody id="bid-history">
            @forelse ($state['bids'] as $bid)
                <tr><td>{{ $bid['bidder'] }}</td><td>Rp {{ number_format($bid['amount'], 0, ',', '.') }}</td><td>{{ $bid['time'] }}</td></tr>
            @empty
                <tr><td colspan="3" class="muted">Belum ada bid. Jadilah yang pertama!</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection

@push('scripts')
<script>
    // Halaman ini mengambil data lelang terbaru setiap 3 detik,
    // jadi bid dari pembeli lain langsung terlihat tanpa refresh.
    const statusUrl = @json(route('auctions.status', $auction));
    const increment = {{ (float) $auction->bid_increment }};
    let state = @json($state);
    let clockOffset = new Date(state.server_time) - new Date(); // selisih jam server dan jam laptop

    const rupiah = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');
    const el = (id) => document.getElementById(id);

    function render() {
        el('current-price').textContent = state.current_price !== null ? rupiah(state.current_price) : 'Belum ada bid';

        if (el('min-bid')) {
            el('min-bid').textContent = rupiah(state.minimum_next_bid);
            el('amount').min = Math.ceil(state.minimum_next_bid);
            if (Number(el('amount').value) < state.minimum_next_bid) {
                el('amount').value = Math.ceil(state.minimum_next_bid);
            }
        }

        const rows = state.bids.length
            ? state.bids.map(b => `<tr><td>${b.bidder}</td><td>${rupiah(b.amount)}</td><td>${b.time}</td></tr>`).join('')
            : '<tr><td colspan="3" class="muted">Belum ada bid. Jadilah yang pertama!</td></tr>';
        el('bid-history').innerHTML = rows;

        if (state.status !== 'running') {
            const labels = {
                finished: state.closed_by === 'seller'
                    ? 'Lelang ditutup penjual (Terima Bid Sekarang). Pemenang: ' + state.winner
                    : 'Lelang selesai. Pemenang: ' + (state.winner ?? '-'),
                no_winner: 'Lelang berakhir tanpa bid.',
                cancelled: 'Lelang dibatalkan penjual.',
            };
            el('result').textContent = labels[state.status] ?? 'Lelang sudah berakhir.';
            el('result').style.display = 'block';
            el('countdown').textContent = 'Selesai';
            if (el('bid-form')) {
                el('bid-form').style.display = 'none';
            }
        }
    }

    function tick() {
        if (state.status !== 'running') return;
        const left = new Date(state.ends_at) - (new Date().getTime() + clockOffset);
        if (left <= 0) {
            el('countdown').textContent = 'Menunggu penutupan...';
            return;
        }
        const d = Math.floor(left / 86400000);
        const h = Math.floor(left / 3600000) % 24;
        const m = Math.floor(left / 60000) % 60;
        const s = Math.floor(left / 1000) % 60;
        el('countdown').textContent = (d ? d + ' hari ' : '') + `${h} jam ${m} menit ${s} detik`;
    }

    async function refresh() {
        try {
            const res = await fetch(statusUrl, { headers: { 'Accept': 'application/json' } });
            if (res.ok) {
                state = await res.json();
                clockOffset = new Date(state.server_time) - new Date();
                render();
            }
        } catch (e) {
            // koneksi putus sebentar, coba lagi di putaran berikutnya
        }
    }

    if (el('plus-one')) {
        el('plus-one').addEventListener('click', () => {
            const current = Number(el('amount').value) || state.minimum_next_bid;
            el('amount').value = Math.ceil(Math.max(current, state.minimum_next_bid) + increment);
        });
    }

    render();
    tick();
    setInterval(tick, 1000);
    setInterval(refresh, 3000);
</script>
@endpush
