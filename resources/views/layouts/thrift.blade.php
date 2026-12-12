
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ThriftLoop')</title>

    <style>
        :root {
            --cream: #F8F6F0;
            --green: #234B3B;
            --green-light: #315E49;
            --sage: #A8B5A0;
            --sage-light: #EAF0E8;
            --white: #FFFFFF;
            --dark: #252A26;
            --muted: #777F78;
            --border: #E8E8E0;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--cream);
            color: var(--dark);
            line-height: 1.7;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* NAVBAR */
        .navbar {
            background: var(--green);
            color: var(--white);
            padding: 17px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            box-shadow: 0 4px 15px rgba(35,75,59,0.12);
        }

        .brand {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand span {
            color: #C4D2BD;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .nav-links a {
            font-size: 14px;
            color: #F4F5F0;
            transition: 0.25s;
        }

        .nav-links a:hover {
            color: #C4D2BD;
        }

        .nav-user {
            font-size: 13px;
            color: #D8E1D5;
            padding: 7px 13px;
            background: rgba(255,255,255,0.10);
            border-radius: 20px;
        }

        /* MAIN CONTENT */
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            min-height: 65vh;
        }

        h1, h2, h3 {
            color: var(--green);
            line-height: 1.3;
        }

        h1 {
            font-size: 32px;
        }

        h2 {
            font-size: 25px;
        }

        p {
            color: var(--muted);
        }

        /* CARD */
        .card {
            background: var(--white);
            padding: 27px;
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: 0 7px 22px rgba(35,75,59,0.06);
            margin-bottom: 24px;
            transition: 0.25s;
        }

        .card:hover {
            box-shadow: 0 10px 26px rgba(35,75,59,0.10);
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            background: var(--green);
            color: var(--white);
            border: none;
            border-radius: 8px;
            padding: 11px 21px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: 0.25s;
        }

        .btn:hover {
            background: var(--green-light);
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(35,75,59,0.15);
        }

        .btn-secondary {
            background: var(--sage);
            color: var(--green);
        }

        .btn-secondary:hover {
            background: #BDCCB5;
            color: var(--green);
        }

        /* FORM */
        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            margin: 7px 0 16px;
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 14px;
            background: var(--white);
            color: var(--dark);
            transition: 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--sage);
            box-shadow: 0 0 0 3px rgba(168,181,160,0.20);
        }

        label {
            font-size: 14px;
            font-weight: 600;
            color: var(--green);
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            font-size: 14px;
        }

        th {
            background: var(--sage-light);
            color: var(--green);
            font-weight: 700;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #FAFBF8;
        }

        /* ALERT */
        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 22px;
        }

        .alert-success {
            background: #E5F3E7;
            color: #245C35;
            border: 1px solid #C6E5CB;
        }

        .alert-error {
            background: #FCE8E6;
            color: #9B2C2C;
            border: 1px solid #F4C7C3;
        }

        /* BADGE */
        .badge {
            display: inline-block;
            padding: 5px 13px;
            border-radius: 20px;
            background: var(--sage-light);
            color: var(--green);
            font-size: 12px;
            font-weight: 600;
        }

        /* FOOTER */
        footer {
            background: var(--green);
            color: #E6EDE4;
            text-align: center;
            padding: 25px;
            margin-top: 60px;
            font-size: 13px;
        }

        footer p {
            color: #D8E1D5;
            margin: 5px 0 0;
        }

        /* RESPONSIVE */
        @media (max-width: 700px) {
            .navbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .nav-links {
                gap: 13px;
            }

            .container {
                width: 94%;
                margin: 24px auto;
            }

            h1 {
                font-size: 26px;
            }

            .card {
                padding: 18px;
                overflow-x: auto;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <nav class="navbar">
        <a href="{{ route('auctions.index') }}" class="brand">
            ThriftLoop<span>.</span>
        </a>

        <div class="nav-links">
            <a href="{{ route('auctions.index') }}">Lelang</a>

            @auth
                @if(auth()->user()->role === 'seller')
                    <a href="{{ route('seller.products.index') }}">Produk Saya</a>
                    <a href="{{ route('seller.auctions.index') }}">Lelang Saya</a>
                @endif

                @if(auth()->user()->role === 'buyer')
                    <a href="{{ route('buyer.orders.index') }}">Pesanan Saya</a>
                @endif

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.curation.index') }}">Kurasi</a>
                @endif

                <span class="nav-user">
                    {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST" style="display:inline; margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin:0; padding-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <strong>ThriftLoop.</strong>
        <p>Give clothes a second life.</p>
        <p>© {{ date('Y') }} ThriftLoop. All rights reserved.</p>
    </footer>

    @stack('scripts')
</body>
</html>
