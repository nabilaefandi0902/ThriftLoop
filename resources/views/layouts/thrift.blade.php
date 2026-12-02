<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ThriftLoop')</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f5; margin: 0; color: #222; }
        nav { background: #245c45; padding: 14px 30px; display: flex; gap: 18px; align-items: center; flex-wrap: wrap; }
        nav a, nav button { color: white; text-decoration: none; font-size: 14px; background: none; border: none; cursor: pointer; padding: 0; font-family: inherit; }
        nav .brand { font-weight: bold; font-size: 18px; margin-right: auto; }
        .container { max-width: 960px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; }
        h2 { color: #245c45; margin-top: 0; }
        .success { background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 15px; }
        .error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px; margin-bottom: 15px; }
        .card { border: 1px solid #ddd; padding: 18px; border-radius: 8px; margin-top: 15px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 5px; font-size: 13px; background: #fff3cd; color: #856404; }
        .badge.green { background: #d4edda; color: #155724; }
        .badge.grey { background: #e2e3e5; color: #383d41; }
        .btn { display: inline-block; background: #245c45; color: white; padding: 10px 16px; border-radius: 6px; text-decoration: none; border: none; cursor: pointer; font-size: 14px; }
        .btn.secondary { background: #6c757d; }
        .btn.warning { background: #c07a00; }
        .btn:disabled { background: #aaa; cursor: not-allowed; }
        label { display: block; font-weight: bold; margin: 12px 0 6px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #eee; font-size: 14px; }
        .muted { color: #777; font-size: 14px; }
        .price { font-size: 26px; font-weight: bold; color: #245c45; }
        .row { display: flex; gap: 20px; flex-wrap: wrap; }
        .row > div { flex: 1; min-width: 200px; }
        .inline { display: inline; }
    </style>
</head>
<body>
<nav>
    <a href="{{ route('auctions.index') }}" class="brand">ThriftLoop</a>
    <a href="{{ route('auctions.index') }}">Lelang</a>
    @auth
        @if (auth()->user()->isSeller())
            <a href="{{ route('seller.products.index') }}">Produk Saya</a>
            <a href="{{ route('seller.auctions.index') }}">Lelang Saya</a>
        @elseif (auth()->user()->isBuyer())
            <a href="{{ route('buyer.orders.index') }}">Pesanan Saya</a>
        @elseif (auth()->user()->isAdmin())
            <a href="{{ route('admin.curation.index') }}">Kurasi</a>
        @endif
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit">Logout ({{ auth()->user()->name }})</button>
        </form>
    @endauth
</nav>

<div class="container">
    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')
</div>

@stack('scripts')
</body>
</html>
