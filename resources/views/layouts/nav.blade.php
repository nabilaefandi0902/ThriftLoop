{{-- Menu atas yang sama dengan layouts/thrift, untuk halaman yang tidak memakai layout tersebut. --}}
<style>
    .tl-nav { background: #245c45; padding: 14px 30px; margin: -30px -30px 30px; display: flex; gap: 18px; align-items: center; flex-wrap: wrap; font-family: Arial, sans-serif; }
    .tl-nav a, .tl-nav button { color: white; text-decoration: none; font-size: 14px; background: none; border: none; cursor: pointer; padding: 0; font-family: inherit; }
    .tl-nav .brand { font-weight: bold; font-size: 18px; margin-right: auto; }
    .tl-nav form { display: inline; margin: 0; }
</style>
<nav class="tl-nav">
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
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout ({{ auth()->user()->name }})</button>
        </form>
    @endauth
</nav>
