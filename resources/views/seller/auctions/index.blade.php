@extends('layouts.thrift')

@section('title', 'Lelang Saya - ThriftLoop')

@section('content')
    <h2>Lelang Saya</h2>
    <p class="muted">Pantau bid yang masuk. Kalau harganya sudah cocok, kamu bisa menutup lelang lebih awal.</p>

    @php($labels = ['running' => 'Berjalan', 'finished' => 'Selesai', 'no_winner' => 'Tanpa pemenang', 'cancelled' => 'Dibatalkan'])

    @forelse ($auctions as $auction)
        <div class="card">
            <h3 style="margin-top:0">{{ $auction->product->title }}</h3>
            <span class="badge {{ $auction->status === 'running' ? 'green' : 'grey' }}">{{ $labels[$auction->status] ?? $auction->status }}</span>
            @if ($auction->closed_by === 'seller' && $auction->status === 'finished')
                <span class="badge">Ditutup lewat Terima Bid Sekarang</span>
            @endif

            <p>
                Harga awal Rp {{ number_format($auction->start_price, 0, ',', '.') }} ·
                Bid tertinggi:
                <strong>{{ $auction->current_price !== null ? 'Rp '.number_format($auction->current_price, 0, ',', '.') : '-' }}</strong>
                ({{ $auction->bids_count }} bid)
            </p>
            <p class="muted">
                @if ($auction->status === 'running')
                    Berakhir {{ $auction->ends_at->format('d M Y H:i') }} ({{ $auction->ends_at->diffForHumans() }})
                @elseif ($auction->winner)
                    Pemenang: {{ \App\Models\Auction::maskName($auction->winner->name) }}
                @endif
            </p>

            <a href="{{ route('auctions.show', $auction) }}" class="btn secondary">Lihat Halaman Lelang</a>

            @if ($auction->status === 'running')
                @if ($auction->bids_count > 0)
                    <form action="{{ route('seller.auctions.accept', $auction) }}" method="POST" class="inline"
                          onsubmit="return confirm('Lelang akan ditutup dan barang dijual ke bid tertinggi saat ini. Lanjutkan?')">
                        @csrf
                        <button type="submit" class="btn">Terima Bid Sekarang</button>
                    </form>
                @else
                    <form action="{{ route('seller.auctions.cancel', $auction) }}" method="POST" class="inline"
                          onsubmit="return confirm('Batalkan lelang ini?')">
                        @csrf
                        <button type="submit" class="btn warning">Batalkan Lelang</button>
                    </form>
                @endif
            @endif
        </div>
    @empty
        <p class="muted">Belum ada lelang. Buka lelang dari menu <a href="{{ route('seller.products.index') }}">Produk Saya</a> untuk produk yang sudah lolos kurasi.</p>
    @endforelse
@endsection
