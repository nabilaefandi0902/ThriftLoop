<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - ThriftLoop</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --cream: #F8F6F0;
            --green: #234B3B;
            --green-light: #315E49;
            --sage: #A8B5A0;
            --sage-light: #EAF0E8;
            --muted: #777F78;
            --border: #E8E8E0;
        }

        body {
            min-height: 100vh;
            background: var(--cream);
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 18px;
        }

        .page-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 610px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 18px 55px rgba(35,75,59,.09);
        }

        /* PANEL KIRI */

        .side-panel {
            background: var(--green);
            color: white;
            padding: 48px;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .brand span {
            color: var(--sage);
        }

        .side-content {
            position: relative;
            z-index: 2;
            margin: auto 0;
        }

        .side-label {
            color: #B9C9B1;
            font-size: 10px;
            letter-spacing: 2.5px;
            margin-bottom: 22px;
        }

        .side-content h1 {
            font-family: Georgia, serif;
            font-size: 47px;
            line-height: 1.2;
            font-weight: normal;
            margin-bottom: 20px;
        }

        .side-content h1 span {
            display: block;
            color: #B9C9B1;
            font-style: italic;
        }

        .side-content p {
            color: #D4DED1;
            font-size: 13px;
            line-height: 1.9;
            max-width: 340px;
        }

        .side-footer {
            color: #C4D0C2;
            font-size: 11px;
            letter-spacing: .5px;
            position: relative;
            z-index: 2;
        }

        .decoration {
            position: absolute;
            width: 330px;
            height: 330px;
            border: 1px solid rgba(234,240,232,.2);
            border-radius: 50%;
            right: -130px;
            bottom: -100px;
        }

        .decoration::before {
            content: "";
            position: absolute;
            inset: 35px;
            border: 1px solid rgba(234,240,232,.2);
            border-radius: 50%;
        }

        .decoration::after {
            content: "";
            position: absolute;
            width: 130px;
            height: 130px;
            background: rgba(168,181,160,.16);
            border-radius: 50%;
            top: 100px;
            left: 100px;
        }

        /* PANEL FORM */

        .form-panel {
            padding: 55px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 30px;
        }

        .form-heading small {
            color: #82947F;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .form-heading h2 {
            color: var(--green);
            font-family: Georgia, serif;
            font-size: 34px;
            font-weight: normal;
            margin: 12px 0 9px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .alert-success {
            background: var(--sage-light);
            color: var(--green);
            padding: 13px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .alert-error {
            background: #FFF0EE;
            color: #B33C35;
            padding: 13px 16px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .alert-error p {
            margin: 5px 0;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            color: #344B3C;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid var(--border);
            background: #FCFCFA;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        input:focus {
            border-color: var(--sage);
            box-shadow: 0 0 0 3px rgba(168,181,160,.15);
        }

        .submit-button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            background: var(--green);
            color: white;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            margin-top: 8px;
        }

        .submit-button:hover {
            background: var(--green-light);
            transform: translateY(-2px);
        }

        .form-bottom {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            margin-top: 25px;
        }

        .form-bottom a {
            color: var(--green);
            font-weight: 700;
            text-decoration: none;
        }

        .form-bottom a:hover {
            text-decoration: underline;
        }

        .back-home {
            display: block;
            text-align: center;
            color: #929990;
            text-decoration: none;
            font-size: 11px;
            margin-top: 25px;
        }

        .back-home:hover {
            color: var(--green);
        }

        @media(max-width: 750px) {
            .page-wrapper {
                max-width: 480px;
                grid-template-columns: 1fr;
            }

            .side-panel {
                min-height: 230px;
                padding: 28px;
            }

            .side-content {
                margin: 35px 0 10px;
            }

            .side-content h1 {
                font-size: 33px;
            }

            .side-content p {
                font-size: 12px;
            }

            .side-footer {
                display: none;
            }

            .form-panel {
                padding: 38px 28px;
            }
        }
    </style>
</head>

<body>

    <div class="page-wrapper">

        <section class="side-panel">

            <div class="brand">Thrift<span>Loop.</span></div>

            <div class="side-content">
                <div class="side-label">PASAR FASHION PRELOVED</div>

                <h1>
                    Gaya Baru.
                    <span>Cerita Baru.</span>
                </h1>

                <p>
                    Setiap pilihan punya cerita.
                    Temukan koleksi favoritmu dan berikan
                    kesempatan kedua untuk fashion pilihan.
                </p>
            </div>

            <div class="side-footer">
                © 2026 ThriftLoop · Fashion with a Second Story.
            </div>

            <div class="decoration"></div>

        </section>

        <section class="form-panel">

            <div class="form-heading">
                <small>SELAMAT DATANG KEMBALI</small>
                <h2>Masuk ke Akun</h2>
                <p>
                    Senang melihatmu kembali.
                    Masuk untuk melanjutkan perjalananmu di ThriftLoop.
                </p>
            </div>

            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email kamu"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="submit-button">
                    Masuk ke ThriftLoop →
                </button>
            </form>

            <div class="form-bottom">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>

            <a href="/" class="back-home">
                ← Kembali ke Beranda
            </a>

        </section>

    </div>

</body>
</html>