<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThriftLoop - Temukan Gaya, Temukan Cerita</title>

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
            --dark: #252A26;
            --muted: #777F78;
            --border: #E8E8E0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--cream);
            color: var(--dark);
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */

        nav {
            height: 82px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--cream);
            position: relative;
            z-index: 10;
            border-bottom: 1px solid rgba(35,75,59,.08);
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1.5px;
            color: var(--green);
        }

        .logo span {
            color: var(--sage);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .nav-links a {
            color: var(--green);
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-links a:hover {
            color: var(--sage);
        }

        .nav-links .register {
            background: var(--green);
            color: white;
            padding: 13px 24px;
            border-radius: 7px;
        }

        .nav-links .register:hover {
            background: var(--green-light);
            color: white;
        }

        /* HERO */

        .hero {
            padding: 75px 8% 85px;
            background:
                radial-gradient(circle at 90% 10%, rgba(168,181,160,.23), transparent 28%),
                linear-gradient(120deg, #EAF0E8, #F0F0E7);
            overflow: hidden;
            position: relative;
        }

        .hero-inner {
            max-width: 1250px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            align-items: center;
            gap: 55px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .tagline {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #52715D;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 27px;
        }

        .tagline::before {
            content: "";
            width: 28px;
            height: 1px;
            background: var(--sage);
        }

        .hero h1 {
            font-family: Georgia, serif;
            font-size: clamp(45px, 5.5vw, 75px);
            line-height: 1.08;
            font-weight: normal;
            color: var(--green);
            letter-spacing: -2px;
            margin-bottom: 25px;
        }

        .hero h1 span {
            display: block;
            color: #82947F;
            font-style: italic;
        }

        .hero-description {
            color: #69766C;
            font-size: 15px;
            line-height: 1.9;
            max-width: 490px;
            margin-bottom: 32px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        .hero-button {
            display: inline-block;
            background: var(--green);
            color: white;
            padding: 16px 27px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            transition: .25s;
        }

        .hero-button:hover {
            background: var(--green-light);
            transform: translateY(-3px);
        }

        .hero-secondary {
            color: var(--green);
            font-size: 13px;
            font-weight: 600;
        }

        .hero-secondary:hover {
            text-decoration: underline;
        }

        /* HERO DECORATION */

        .hero-visual {
            min-height: 420px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .visual-circle {
            width: 345px;
            height: 345px;
            border-radius: 50%;
            background: #D9E3D6;
            position: absolute;
        }

        .visual-circle::before {
            content: "";
            position: absolute;
            inset: 23px;
            border: 1px solid rgba(35,75,59,.23);
            border-radius: 50%;
        }

        .visual-circle::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: #B6C6B1;
            top: 77px;
            left: 77px;
        }

        .visual-card {
            position: absolute;
            z-index: 2;
            background: var(--green);
            color: white;
            width: 235px;
            padding: 27px;
            border-radius: 14px;
            box-shadow: 0 22px 50px rgba(35,75,59,.17);
            transform: rotate(-5deg);
        }

        .visual-card small {
            display: block;
            color: #B9C9B1;
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 19px;
        }

        .visual-card h2 {
            font-family: Georgia, serif;
            font-size: 29px;
            font-weight: normal;
            line-height: 1.2;
            margin-bottom: 18px;
        }

        .visual-card p {
            color: #D4DED1;
            font-size: 11px;
            line-height: 1.7;
        }

        .visual-number {
            position: absolute;
            right: 5px;
            bottom: 0;
            color: rgba(35,75,59,.13);
            font-family: Georgia, serif;
            font-size: 125px;
            font-style: italic;
            font-weight: bold;
        }

        .floating-note {
            position: absolute;
            z-index: 3;
            background: white;
            padding: 14px 18px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(35,75,59,.10);
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
        }

        .note-one {
            top: 45px;
            right: 0;
        }

        .note-two {
            bottom: 43px;
            left: 0;
        }

        /* INTRO STRIP */

        .intro-strip {
            background: var(--green);
            padding: 23px 8%;
            color: white;
        }

        .intro-inner {
            max-width: 1250px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .intro-inner p {
            color: #E0E8DF;
            font-size: 13px;
            letter-spacing: .4px;
        }

        .intro-inner strong {
            color: #B9C9B1;
            font-family: Georgia, serif;
            font-size: 20px;
            font-weight: normal;
        }

        /* SECTION GENERAL */

        .section {
            padding: 85px 8%;
        }

        .section-inner {
            max-width: 1250px;
            margin: auto;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-label {
            color: #82947F;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2.5px;
            margin-bottom: 13px;
        }

        .section-heading h2 {
            color: var(--green);
            font-family: Georgia, serif;
            font-size: clamp(30px, 3.5vw, 42px);
            font-weight: normal;
            margin-bottom: 14px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
            max-width: 590px;
            margin: auto;
        }

        /* BENEFITS */

        .benefit-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .benefit-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 30px 26px;
            transition: .25s;
        }

        .benefit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 13px 30px rgba(35,75,59,.07);
            border-color: var(--sage);
        }

        .benefit-number {
            color: #A8B5A0;
            font-family: Georgia, serif;
            font-size: 30px;
            margin-bottom: 23px;
        }

        .benefit-card h3 {
            color: var(--green);
            font-family: Georgia, serif;
            font-size: 22px;
            font-weight: normal;
            margin-bottom: 12px;
        }

        .benefit-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* HOW IT WORKS */

        .how-section {
            background: #EAF0E8;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 45px;
        }

        .step {
            padding: 28px;
            background: rgba(255,255,255,.65);
            border-radius: 14px;
            border: 1px solid rgba(35,75,59,.08);
        }

        .step-number {
            width: 43px;
            height: 43px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--green);
            color: white;
            border-radius: 50%;
            font-family: Georgia, serif;
            font-size: 19px;
            margin-bottom: 21px;
        }

        .step h3 {
            color: var(--green);
            font-family: Georgia, serif;
            font-size: 21px;
            font-weight: normal;
            margin-bottom: 11px;
        }

        .step p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* CTA */

        .cta-section {
            padding: 85px 8%;
            background: var(--cream);
        }

        .cta-box {
            max-width: 1250px;
            margin: auto;
            padding: 60px 35px;
            text-align: center;
            border-radius: 20px;
            background: var(--green);
            position: relative;
            overflow: hidden;
        }

        .cta-box::before,
        .cta-box::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border: 1px solid rgba(234,240,232,.18);
            border-radius: 50%;
        }

        .cta-box::before {
            left: -100px;
            top: -130px;
        }

        .cta-box::after {
            right: -100px;
            bottom: -130px;
        }

        .cta-box h2 {
            position: relative;
            z-index: 1;
            color: white;
            font-family: Georgia, serif;
            font-size: clamp(30px, 4vw, 43px);
            font-weight: normal;
            margin-bottom: 15px;
        }

        .cta-box p {
            position: relative;
            z-index: 1;
            color: #D4DED1;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 27px;
        }

        .cta-button {
            position: relative;
            z-index: 1;
            display: inline-block;
            padding: 14px 27px;
            background: #EAF0E8;
            color: var(--green);
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .cta-button:hover {
            background: white;
            transform: translateY(-3px);
        }

        /* FOOTER */

        footer {
            background: #193A2D;
            color: #EAF0E8;
            padding: 35px 8%;
        }

        .footer-inner {
            max-width: 1250px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .footer-logo {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 8px;
        }

        .footer-logo span {
            color: #A8B5A0;
        }

        .footer-description {
            color: #C1CEC2;
            font-size: 12px;
        }

        .footer-copy {
            color: #C1CEC2;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media(max-width: 900px) {
            .hero-inner {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .hero-content {
                text-align: center;
            }

            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-actions {
                justify-content: center;
            }

            .hero-visual {
                min-height: 370px;
            }

            .benefit-grid,
            .steps {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            nav {
                height: 72px;
                padding: 0 5%;
            }

            .logo {
                font-size: 22px;
            }

            .nav-links {
                gap: 13px;
            }

            .nav-links a {
                font-size: 11px;
            }

            .nav-links .register {
                padding: 11px 13px;
            }

            .hero {
                padding: 65px 6% 40px;
            }

            .hero h1 {
                font-size: 45px;
            }

            .hero-description {
                font-size: 13px;
            }

            .hero-visual {
                min-height: 320px;
            }

            .visual-circle {
                width: 260px;
                height: 260px;
            }

            .visual-circle::after {
                width: 145px;
                height: 145px;
                top: 57px;
                left: 57px;
            }

            .visual-circle::before {
                inset: 18px;
            }

            .visual-card {
                width: 195px;
                padding: 22px;
            }

            .visual-card h2 {
                font-size: 25px;
            }

            .note-one {
                right: -5px;
                top: 20px;
            }

            .note-two {
                left: -5px;
                bottom: 20px;
            }

            .visual-number {
                font-size: 85px;
            }

            .intro-inner {
                text-align: center;
                justify-content: center;
            }

            .section {
                padding: 65px 6%;
            }

            .cta-section {
                padding: 60px 6%;
            }

            .cta-box {
                padding: 45px 20px;
            }

            footer {
                padding: 30px 6%;
            }

            .footer-inner {
                text-align: center;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <div class="logo">Thrift<span>Loop.</span></div>

        <div class="nav-links">
            <a href="/">Beranda</a>
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}" class="register">Daftar</a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-inner">

            <div class="hero-content">
                <div class="tagline">PASAR FASHION PRELOVED</div>

                <h1>
                    Temukan Gaya.
                    <span>Temukan Cerita.</span>
                </h1>

                <p class="hero-description">
                    Setiap pakaian punya cerita. Temukan koleksi fashion
                    preloved pilihan, ikuti lelang, dan berikan kesempatan
                    baru untuk barang yang istimewa.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('auctions.index') }}" class="hero-button">
                        Jelajahi Lelang →
                    </a>

                    <a href="#tentang" class="hero-secondary">
                        Kenali ThriftLoop
                    </a>
                </div>
            </div>

            <div class="hero-visual">
                <div class="visual-circle"></div>

                <div class="visual-number">01</div>

                <div class="visual-card">
                    <small>THRIFTLOOP COLLECTION</small>
                    <h2>Fashion with a Second Story.</h2>
                    <p>
                        Pilihan unik. Kesempatan baru.
                        Gaya yang lebih bermakna.
                    </p>
                </div>

                <div class="floating-note note-one">
                    ✦ Pilihan Preloved
                </div>

                <div class="floating-note note-two">
                    ♡ Beri Kesempatan Kedua
                </div>
            </div>

        </div>
    </section>

    <!-- INTRO STRIP -->
    <section class="intro-strip">
        <div class="intro-inner">
            <p>Lebih dari sekadar pakaian bekas.</p>
            <strong>Setiap pilihan punya cerita.</strong>
            <p>Temukan gaya yang mencerminkan dirimu.</p>
        </div>
    </section>

    <!-- ABOUT / BENEFITS -->
    <section class="section" id="tentang">
        <div class="section-inner">

            <div class="section-heading">
                <div class="section-label">MENGENAL THRIFTLOOP</div>
                <h2>Lebih dari Sekadar Fashion</h2>
                <p>
                    ThriftLoop menjadi tempat untuk menemukan koleksi
                    fashion preloved, mengikuti pengalaman lelang,
                    dan memberikan kehidupan baru pada setiap barang.
                </p>
            </div>

            <div class="benefit-grid">

                <div class="benefit-card">
                    <div class="benefit-number">01</div>
                    <h3>Temukan Keunikan</h3>
                    <p>
                        Jelajahi berbagai pilihan fashion preloved
                        yang memiliki karakter dan cerita tersendiri.
                    </p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-number">02</div>
                    <h3>Pengalaman Lelang</h3>
                    <p>
                        Berikan penawaran terbaik dan rasakan pengalaman
                        mendapatkan barang melalui sistem lelang.
                    </p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-number">03</div>
                    <h3>Kesempatan Kedua</h3>
                    <p>
                        Berikan kesempatan baru untuk barang preloved
                        agar dapat kembali digunakan dan dihargai.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="section how-section">
        <div class="section-inner">

            <div class="section-heading">
                <div class="section-label">CARA KERJA THRIFTLOOP</div>
                <h2>Mulai dari Menemukan Favoritmu</h2>
                <p>
                    Ikuti langkah sederhana untuk mendapatkan
                    koleksi pilihan melalui ThriftLoop.
                </p>
            </div>

            <div class="steps">

                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Jelajahi Koleksi</h3>
                    <p>
                        Temukan berbagai barang preloved yang
                        tersedia dalam daftar lelang.
                    </p>
                </div>

                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Berikan Penawaran</h3>
                    <p>
                        Ikuti lelang dan ajukan penawaran sesuai
                        dengan keinginanmu.
                    </p>
                </div>

                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Menangkan Pilihan</h3>
                    <p>
                        Jika berhasil memenangkan lelang,
                        lanjutkan proses pembayaran pesananmu.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="cta-box">
            <h2>Cerita Barumu Dimulai di Sini.</h2>

            <p>
                Temukan koleksi menarik dan jadilah bagian
                dari perjalanan fashion yang lebih bermakna.
            </p>

            <a href="{{ route('auctions.index') }}" class="cta-button">
                Mulai Jelajahi →
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-inner">

            <div>
                <div class="footer-logo">Thrift<span>Loop.</span></div>
                <div class="footer-description">
                    Berikan kesempatan kedua untuk setiap cerita fashion.
                </div>
            </div>

            <div class="footer-copy">
                © 2026 ThriftLoop. Seluruh hak cipta dilindungi.
            </div>

        </div>
    </footer>

</body>
</html>