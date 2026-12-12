
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThriftLoop - Fashion Finds a New Story</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F8F6F0;
            color: #234B3B;
        }

        /* NAVBAR */
        nav {
            height: 80px;
            padding: 0 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #F8F6F0;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            letter-spacing: -1px;
        }

        .logo span {
            color: #A8B5A0;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .nav-links a {
            text-decoration: none;
            color: #234B3B;
            font-size: 14px;
        }

        .nav-links .register {
            background: #234B3B;
            color: white;
            padding: 13px 25px;
            border-radius: 6px;
        }

        /* HERO */
        .hero {
            min-height: 590px;
            padding: 70px 8%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: linear-gradient(135deg, #EAF0E8, #DCE7DA, #F1F0E5);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(168, 181, 160, 0.25);
            top: -150px;
            left: -100px;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(35, 75, 59, 0.08);
            bottom: -130px;
            right: -60px;
        }

        .hero-content {
            max-width: 750px;
            position: relative;
            z-index: 1;
        }

        .tagline {
            display: inline-block;
            padding: 9px 18px;
            border: 1px solid #A8B5A0;
            border-radius: 30px;
            font-size: 12px;
            letter-spacing: 2px;
            margin-bottom: 25px;
            color: #45634F;
        }

        .hero h1 {
            font-family: Georgia, serif;
            font-size: 65px;
            line-height: 1.15;
            font-weight: normal;
            margin-bottom: 22px;
        }

        .hero p {
            color: #68746A;
            font-size: 16px;
            line-height: 1.8;
            max-width: 590px;
            margin: 0 auto 35px;
        }

        .hero-button {
            display: inline-block;
            background: #234B3B;
            color: white;
            padding: 16px 32px;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
        }

        .hero-button:hover {
            background: #3D6651;
            transform: translateY(-3px);
        }

        /* ABOUT */
        .about {
            padding: 65px 8%;
            text-align: center;
        }

        .about h2 {
            font-family: Georgia, serif;
            font-size: 34px;
            font-weight: normal;
            margin-bottom: 18px;
        }

        .about p {
            max-width: 650px;
            margin: auto;
            color: #777F78;
            line-height: 1.8;
            font-size: 14px;
        }

        .line {
            width: 55px;
            height: 3px;
            background: #A8B5A0;
            margin: 0 auto 25px;
        }

        /* FOOTER */
        footer {
            background: #234B3B;
            color: #EAF0E8;
            text-align: center;
            padding: 23px;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            nav {
                padding: 0 5%;
            }

            .logo {
                font-size: 22px;
            }

            .nav-links {
                gap: 13px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .nav-links .register {
                padding: 10px 13px;
            }

            .hero {
                min-height: 520px;
                padding: 50px 6%;
            }

            .hero h1 {
                font-size: 43px;
            }

            .hero p {
                font-size: 14px;
            }

            .about h2 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">Thrift<span>Loop.</span></div>

        <div class="nav-links">
            <a href="/">Home</a>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="register">Register</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <div class="tagline">PRE-LOVED FASHION MARKETPLACE</div>

            <h1>Fashion Finds<br>A New Story.</h1>

            <p>
                Discover unique pre-loved fashion and give every piece
                a second chance. Find your style and make fashion
                more meaningful with ThriftLoop.
            </p>

            <a href="{{ route('auctions.index') }}" class="hero-button">
                Explore Collection →
            </a>
        </div>
    </section>

    <section class="about">
        <h2>More Than Just Fashion</h2>
        <div class="line"></div>

        <p>
            ThriftLoop is a place to discover unique fashion pieces,
            give pre-loved items a new life, and create a more
            thoughtful way to enjoy fashion.
        </p>
    </section>

    <footer>
        © 2026 ThriftLoop. Give Fashion a Second Chance.
    </footer>

</body>
</html>
