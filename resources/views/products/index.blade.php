```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk Saya - ThriftLoop</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F8F6F0;
            margin: 0;
            padding: 0 0 40px;
            color: #293B30;
        }

        .page-container {
            max-width: 1100px;
            width: 90%;
            margin: 45px auto;
        }

        .page-heading {
            background: #E8EDE5;
            padding: 30px 35px;
            border-radius: 14px;
            margin-bottom: 28px;
            border-left: 5px solid #234B3B;
        }

        .page-heading h2 {
            color: #234B3B;
            font-family: Georgia, serif;
            font-size: 30px;
            font-weight: normal;
            margin: 0 0 8px;
        }

        .page-heading p {
            color: #687568;
            margin: 0;
            font-size: 14px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .toolbar h3 {
            color: #234B3B;
            font-size: 18px;
            margin: 0;
        }

        .add-button {
            display: inline-block;
            background: #234B3B;
            color: white;
            padding: 12px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .add-button:hover {
            background: #315E49;
            transform: translateY(-2px);
        }

        .success {
            background: #E5F3E7;
            color: #245C35;
            padding: 13px 17px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .error {
            background: #FCE8E6;
            color: #9B2C2C;
            padding: 13px 17px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .product {
            background: white;
            border: 1px solid #E8E8E0;
            border-radius: 13px;
            padding: 25px;
            margin-bottom: 18px;
            box-shadow: 0 4px 15px rgba(35,75,59,.04);
            transition: .2s;
        }

        .product:hover {
            box-shadow: 0 8px 22px rgba(35,75,59,.09);
            transform: translateY(-2px);
        }

        .product-image {
            width: 100%;
            height: 300px;
            object-fit: contain;
            background: #F8F6F0;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .product h3 {
            color: #234B3B;
            font-size: 20px;
            margin: 0 0 10px;
        }

        .description {
            color: #777F78;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .product-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }

        .detail {
            background: #F8F6F0;
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 13px;
            color: #687568;
        }

        .detail strong {
            display: block;
            color: #234B3B;
            font-size: 14px;
            margin-top: 4px;
        }

        .status {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 20px;
            background: #EAF0E8;
            color: #234B3B;
            font-size: 12px;
            font-weight: bold;
        }

        .product-actions {
            margin-top: 18px;
        }

        .empty {
            background: white;
            padding: 45px 20px;
            border-radius: 13px;
            text-align: center;
            color: #777F78;
            border: 1px solid #E8E8E0;
        }

        @media (max-width: 600px) {
            .page-container {
                width: 94%;
                margin: 25px auto;
            }

            .page-heading {
                padding: 23px;
            }

            .page-heading h2 {
                font-size: 25px;
            }

            .toolbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .product-details {
                grid-template-columns: 1fr;
            }

            .product {
                padding: 19px;
            }
        }
    </style>
</head>

<body>

@include('layouts.nav')

<div class="page-container">

    <div class="page-heading">
        <h2>Produk Saya</h2>
        <p>Kelola dan pantau produk thrift yang kamu jual di ThriftLoop.</p>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="toolbar">
        <h3>Daftar Produk</h3>

        <a href="{{ route('seller.products.create') }}" class="add-button">
            + Tambah Produk
        </a>
    </div>

    @forelse ($products as $product)

        <div class="product">

            @if (str_contains(strtolower($product->title), 'kemeja'))
                <img
                    src="{{ asset('images/kemeja.jpg') }}"
                    alt="Kemeja"
                    class="product-image"
                >
            @else
                <img
                    src="{{ asset('images/jaket_levis.jpg') }}"
                    alt="Jaket Levi's Vintage"
                    class="product-image"
                >
            @endif

            <h3>{{ $product->title }}</h3>

            <p class="description">
                {{ $product->description }}
            </p>

            <div class="product-details">
                <div class="detail">
                    Harga Awal
                    <strong>
                        Rp {{ number_format($product->base_price, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="detail">
                    Harga Minimum
                    <strong>
                        Rp {{ number_format($product->min_price, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="detail">
                    Kondisi
                    <strong>{{ $product->condition_percentage }}%</strong>
                </div>

                <div class="detail">
                    Ukuran
                    <strong>{{ $product->size_detail }}</strong>
                </div>
            </div>

            <span class="status">
                Status:
                {{ str_replace('_', ' ', ucfirst($product->status)) }}
            </span>

            @if ($product->status === 'verified')
                <div class="product-actions">
                    <a href="{{ route('seller.auctions.create', $product) }}" class="add-button">
                        Buka Lelang
                    </a>
                </div>
            @elseif ($product->status === 'bidding')
                <div class="product-actions">
                    <a href="{{ route('seller.auctions.index') }}" class="add-button">
                        Lihat Lelang
                    </a>
                </div>
            @endif

        </div>

    @empty

        <div class="empty">
            <h3>Belum Ada Produk</h3>
            <p>Silakan tambahkan produk pertamamu ke ThriftLoop.</p>
        </div>

    @endforelse

</div>

</body>
</html>
```