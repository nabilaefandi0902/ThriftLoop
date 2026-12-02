@extends('layouts.thrift')

@section('title', 'Pesanan Saya - ThriftLoop')

@section('content')
    <h2>Pesanan Saya</h2>
    <p class="muted">Lelang yang kamu menangkan muncul di sini. Bayar sebelum batas waktu, kalau tidak barang ditawarkan ke bidder berikutnya.</p>

    @php($labels = ['pending' => 'Menunggu pembayaran', 'paid' => 'Sudah dibayar', 'failed' => 'Batal (lewat batas bayar)'])

    @forelse ($orders as $order)
        <div class="card">
            <h3 style="margin-top:0">{{ $order->product->title }}</h3>
            <p>Harga final: <strong>Rp {{ number_format($order->final_price, 0, ',', '.') }}</strong></p>
            <span class="badge {{ $order->payment_status === 'paid' ? 'green' : ($order->payment_status === 'failed' ? 'grey' : '') }}">
                {{ $labels[$order->payment_status] ?? $order->payment_status }}
            </span>

            @if ($order->payment_status === 'pending' && $order->payment_deadline)
                <p class="muted">Bayar sebelum {{ $order->payment_deadline->format('d M Y H:i') }} ({{ $order->payment_deadline->diffForHumans() }})</p>
                <form action="{{ route('buyer.orders.pay', $order) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn">Bayar (Simulasi)</button>
                </form>
            @endif
        </div>
    @empty
        <p class="muted">Belum ada pesanan. Ikuti <a href="{{ route('auctions.index') }}">lelang</a> dulu.</p>
    @endforelse
@endsection
