@extends('layouts.thrift')

@section('title', 'Lelang - ThriftLoop')

@section('content')
    <h2>Lelang yang Sedang Berjalan</h2>
    <p class="muted">Semua barang di sini sudah lolos kurasi. Bid tertinggi saat waktu habis yang menang.</p>

    @forelse ($auctions as $auction)
        <div class="card">
            <h3 style="margin-top:0">{{ $auction->product->title }}</h3>
            <p class="muted">
                Kondisi {{ $auction->product->condition_percentage }}% · Ukuran {{ $auction->product->size_detail }}
            </p>
            <p>
                @if ($auction->current_price !== null)
                    Bid tertinggi: <strong>Rp {{ number_format($auction->current_price, 0, ',', '.') }}</strong>
                @else
                    Harga awal: <strong>Rp {{ number_format($auction->start_price, 0, ',', '.') }}</strong> (belum ada bid)
                @endif
                · {{ $auction->bids_count }} bid
            </p>
            <p class="muted">Berakhir {{ $auction->ends_at->format('d M Y H:i') }} ({{ $auction->ends_at->diffForHumans() }})</p>
            <a href="{{ route('auctions.show', $auction) }}" class="btn">Lihat Lelang</a>
        </div>
    @empty
        <p class="muted">Belum ada lelang yang sedang berjalan.</p>
    @endforelse
@endsection
