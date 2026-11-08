@extends('layouts.thrift')

@section('title', 'Buka Lelang - ThriftLoop')

@section('content')
    <h2>Buka Lelang</h2>
    <p class="muted">Produk: <strong>{{ $product->title }}</strong> (kondisi {{ $product->condition_percentage }}%, ukuran {{ $product->size_detail }})</p>

    <form action="{{ route('seller.auctions.store', $product) }}" method="POST">
        @csrf

        <label for="start_price">Harga Awal (minimal Rp {{ number_format($minStartPrice, 0, ',', '.') }})</label>
        <input type="number" name="start_price" id="start_price" min="{{ $minStartPrice }}" step="1"
               value="{{ old('start_price', (int) max($minStartPrice, $product->base_price)) }}" required>

        <label for="bid_increment">Kelipatan Bid (minimal Rp {{ number_format($minIncrement, 0, ',', '.') }})</label>
        <input type="number" name="bid_increment" id="bid_increment" min="{{ $minIncrement }}" step="1"
               value="{{ old('bid_increment', 5000) }}" required>

        <label for="duration_days">Durasi Lelang</label>
        <select name="duration_days" id="duration_days" required>
            @foreach ($durations as $days)
                <option value="{{ $days }}" {{ (int) old('duration_days', 3) === $days ? 'selected' : '' }}>{{ $days }} hari</option>
            @endforeach
        </select>

        <p class="muted">
            Catatan: bid yang masuk di 5 menit terakhir akan memperpanjang lelang 5 menit.
            Setelah ada bid, kamu bisa menutup lelang lebih awal lewat tombol "Terima Bid Sekarang".
        </p>

        <button type="submit" class="btn">Mulai Lelang</button>
        <a href="{{ route('seller.products.index') }}" class="btn secondary">Batal</a>
    </form>
@endsection
