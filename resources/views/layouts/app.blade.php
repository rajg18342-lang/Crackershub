<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="images/logo2.png">
    <title>Sri Padmavathi Style | CrackersHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        /* Top Promo Bar */
        .promo-bar {
            background: #00cccc;
            color: white;
            text-align: center;
            font-weight: bold;
            padding: 8px;
            font-size: 14px;
        }

        /* Gokulam Style Navbar */
        .navbar {
            background-color: #cc0000 !important;
            border-bottom: 5px solid #ffcc00;
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 24px;
            color: white !important;
            letter-spacing: 1px;
        }

        .nav-link {
            color: white !important;
            font-weight: 600;
            text-transform: uppercase;
            margin: 0 10px;
            font-size: 14px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #ffcc00 !important;
            transform: scale(1.1);
        }

        .active-link {
            color: #ffcc00 !important;
        }

        footer {
            background: #222;
            color: white;
            padding: 30px 0;
            margin-top: 50px;
            border-top: 5px solid #cc0000;
        }
    </style>
</head>

<body>

    <div class="promo-bar">Minimum Order ₹2000 Only Tamilnadu, other states ₹4000</div>

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm"
        style="background-color: #cc0000; border-bottom: 4px solid #ffcc00;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">💥 CRACKERSHUB</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="{{ url('/') }}">HOME</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="{{ url('/about') }}">ABOUT</a>
                    </li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="{{ url('/price-list') }}">PRICE
                            LIST</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="{{ url('/family-pack') }}">FAMILY
                            PACK</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="{{ url('/gallery') }}">GALLERY</a>
                    </li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="{{ url('/blog') }}">BLOG</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="{{ url('/contact') }}">CONTACT</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>