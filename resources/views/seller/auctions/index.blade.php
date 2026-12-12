```blade
@extends('layouts.thrift')

@section('title', 'Lelang Saya - ThriftLoop')

@section('content')
    @php
        $labels = [
            'running' => 'Berjalan',
            'finished' => 'Selesai',
            'no_winner' => 'Tanpa Pemenang',
            'cancelled' => 'Dibatalkan'
        ];

        $totalLelang = $auctions->count();
        $lelangBerjalan = $auctions->where('status', 'running')->count();
        $lelangSelesai = $auctions->where('status', 'finished')->count();
    @endphp

    <style>
        .my-auctions {
            color: #252A26;
        }

        .auction-hero {
            position: relative;
            overflow: hidden;
            background: #234B3B;
            color: #F8F6F0;
            padding: 38px;
            border-radius: 22px;
            margin-bottom: 30px;
        }

        .auction-hero::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border: 35px solid rgba(255,255,255,.07);
            border-radius: 50%;
            right: -45px;
            top: -85px;
        }

        .auction-hero small {
            letter-spacing: 2px;
            color: #C5D2C5;
            font-size: 11px;
            font-weight: bold;
        }

        .auction-hero h2 {
            font-size: 32px;
            margin: 12px 0;
            color: #fff;
        }

        .auction-hero p {
            color: #E0E8DF;
            margin: 0;
            max-width: 550px;
            line-height: 1.7;
        }

        .auction-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 32px;
        }

        .summary-box {
            background: #fff;
            border: 1px solid #E8E8E0;
            border-radius: 16px;
            padding: 20px;
        }

        .summary-box span {
            display: block;
            color: #777F78;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .summary-box strong {
            font-size: 27px;
            color: #234B3B;
        }

        .auction-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .auction-heading h3 {
            margin: 0;
            color: #234B3B;
            font-size: 21px;
        }

        .auction-heading span {
            font-size: 12px;
            color: #777F78;
            background: #EAF0E8;
            padding: 7px 13px;
            border-radius: 20px;
        }

        .my-auction-card {
            background: #fff;
            border: 1px solid #E8E8E0;
            border-radius: 18px;
            padding: 24px;
            margin-bottom: 17px;
            transition: .2s ease;
        }

        .my-auction-card:hover {
            border-color: #A8B5A0;
            transform: translateY(-2px);
        }

        .auction-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 18px;
        }

        .auction-card-top h3 {
            margin: 0;
            color: #234B3B;
            font-size: 20px;
        }

        .auction-status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
            background: #EAF0E8;
            color: #234B3B;
        }

        .auction-status.grey {
            background: #F0F0EC;
            color: #777F78;
        }

        .auction-accepted {
            display: inline-block;
            margin-top: 9px;
            font-size: 11px;
            color: #8B6A2D;
            background: #F8F0DC;
            padding: 6px 10px;
            border-radius: 20px;
        }

        .auction-details {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            background: #F8F6F0;
            border-radius: 13px;
            padding: 17px;
            margin-bottom: 15px;
        }

        .auction-detail span {
            display: block;
            color: #777F78;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .auction-detail strong {
            color: #234B3B;
            font-size: 15px;
        }

        .auction-info {
            color: #777F78;
            font-size: 13px;
            margin: 12px 0 18px;
        }

        .auction-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .auction-actions .btn {
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .empty-auction {
            background: #fff;
            border: 1px dashed #A8B5A0;
            border-radius: 18px;
            padding: 45px 20px;
            text-align: center;
        }

        .empty-auction .empty-icon {
            font-size: 35px;
            margin-bottom: 12px;
        }

        .empty-auction h3 {
            color: #234B3B;
            margin: 0 0 9px;
        }

        .empty-auction p {
            color: #777F78;
            font-size: 14px;
            line-height: 1.6;
        }

        @media (max-width: 650px) {
            .auction-hero {
                padding: 27px 22px;
            }

            .auction-hero h2 {
                font-size: 25px;
            }

            .auction-summary {
                grid-template-columns: 1fr;
            }

            .auction-details {
                grid-template-columns: 1fr;
            }

            .auction-card-top {
                flex-direction: column;
            }
        }
    </style>

    <div class="my-auctions">

        <div class="auction-hero">
            <small>THRIFTLOOP / RUANG PENJUAL</small>
            <h2>Kelola Lelang Saya</h2>
            <p>Pantau perkembangan lelang, lihat penawaran yang masuk, dan tentukan kapan waktu yang tepat untuk menerima bid.</p>
        </div>

        <div class="auction-summary">
            <div class="summary-box">
                <span>Total Lelang</span>
                <strong>{{ $totalLelang }}</strong>
            </div>

            <div class="summary-box">
                <span>Lelang Berjalan</span>
                <strong>{{ $lelangBerjalan }}</strong>
            </div>

            <div class="summary-box">
                <span>Lelang Selesai</span>
                <strong>{{ $lelangSelesai }}</strong>
            </div>
        </div>

        <div class="auction-heading">
            <h3>Daftar Lelang</h3>
            <span>{{ $totalLelang }} Lelang</span>
        </div>

        @forelse ($auctions as $auction)
            <div class="my-auction-card">

                <div class="auction-card-top">
                    <div>
                        <h3>{{ $auction->product->title }}</h3>

                        @if ($auction->closed_by === 'seller' && $auction->status === 'finished')
                            <span class="auction-accepted">Ditutup melalui Terima Bid Sekarang</span>
                        @endif
                    </div>

                    <span class="auction-status {{ $auction->status === 'running' ? '' : 'grey' }}">
                        {{ $labels[$auction->status] ?? $auction->status }}
                    </span>
                </div>

                <div class="auction-details">
                    <div class="auction-detail">
                        <span>Harga Awal</span>
                        <strong>Rp {{ number_format($auction->start_price, 0, ',', '.') }}</strong>
                    </div>

                    <div class="auction-detail">
                        <span>Bid Tertinggi</span>
                        <strong>
                            {{ $auction->current_price !== null ? 'Rp '.number_format($auction->current_price, 0, ',', '.') : '-' }}
                        </strong>
                    </div>

                    <div class="auction-detail">
                        <span>Jumlah Penawaran</span>
                        <strong>{{ $auction->bids_count }} Bid</strong>
                    </div>
                </div>

                @if ($auction->status === 'running')
                    <p class="auction-info">
                        Berakhir {{ $auction->ends_at->format('d M Y H:i') }}
                        ({{ $auction->ends_at->diffForHumans() }})
                    </p>
                @elseif ($auction->winner)
                    <p class="auction-info">
                        Pemenang:
                        {{ \App\Models\Auction::maskName($auction->winner->name) }}
                    </p>
                @endif

                <div class="auction-actions">
                    <a href="{{ route('auctions.show', $auction) }}" class="btn secondary">
                        Lihat Halaman Lelang
                    </a>

                    @if ($auction->status === 'running')
                        @if ($auction->bids_count > 0)
                            <form action="{{ route('seller.auctions.accept', $auction) }}" method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Lelang akan ditutup dan barang dijual ke bid tertinggi saat ini. Lanjutkan?')">
                                @csrf
                                <button type="submit" class="btn">
                                    Terima Bid Sekarang
                                </button>
                            </form>
                        @else
                            <form action="{{ route('seller.auctions.cancel', $auction) }}" method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Batalkan lelang ini?')">
                                @csrf
                                <button type="submit" class="btn warning">
                                    Batalkan Lelang
                                </button>
                            </form>
                        @endif
                    @endif
                </div>

            </div>
        @empty
            <div class="empty-auction">
                <div class="empty-icon">◇</div>
                <h3>Belum Ada Lelang</h3>
                <p>
                    Produk yang sudah lolos kurasi dapat dibuka menjadi lelang melalui menu Produk Saya.
                    Yuk, mulai lelang pertamamu!
                </p>
                <a href="{{ route('seller.products.index') }}" class="btn">
                    Buka Produk Saya
                </a>
            </div>
        @endforelse

    </div>
@endsection