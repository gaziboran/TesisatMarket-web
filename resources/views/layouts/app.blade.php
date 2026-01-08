<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tesisat Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-color: #FF6600; /* Turuncu */
            --primary-dark-color: #e65c00; /* Koyu Turuncu */
            --secondary-color: #6c757d; /* Gri */
            --success-color: #28a745; /* Yeşil */
            --danger-color: #dc3545; /* Kırmızı */
            --info-color: #17a2b8; /* Mavi */
            --light-color: #f8f9fa; /* Açık Gri */
            --dark-color: #343a40; /* Koyu Gri */
            --bg1: #f7f7f7;
            --bg2: #eaeaea;
            --bg3: #d6d6d6;
        }

        body {
            font-family: 'Arial', sans-serif;
            /* Animasyonlu gradient arkaplan */
            background: linear-gradient(-45deg, var(--bg1), var(--bg2), var(--bg3), #f0f0f0);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }

        @keyframes gradientBG {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }

        .bg-primary, .btn-primary {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: white !important;
        }

        .btn-primary:hover {
             background-color: var(--primary-dark-color) !important;
             border-color: var(--primary-dark-color) !important;
             color: white !important;
        }

        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            min-height: 70px;
            padding-top: 18px;
            padding-bottom: 18px;
            background: #FF6600 !important;
            border-bottom: 2px solid #FF6600;
        }

        .navbar-brand {
             font-weight: bold;
             color: #fff !important;
             font-size: 1.7rem;
        }

        .navbar-nav .nav-link {
            color: #fff !important;
            font-size: 1.15rem;
            transition: text-shadow 0.3s, color 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: #fff !important;
            text-shadow: 0 2px 12px #1e90ff, 0 0px 2px #1e90ff;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }

        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            font-weight: bold;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
            color: var(--dark-color);
            font-weight: bold;
        }

        .table thead th {
            background-color: var(--primary-color);
            color: white;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(255, 165, 0, 0.25);
        }

         /* Sepet ve Sipariş Durum Renkleri */
        .badge.bg-success { background-color: var(--success-color) !important; }
        .badge.bg-warning { background-color: var(--primary-color) !important; color: white !important; }
        .badge.bg-info { background-color: var(--secondary-color) !important; }
        .badge.bg-danger { background-color: var(--danger-color) !important; }

    </style>
    <!-- Animasyonlu SVG çizgili arkaplan -->
    <style>
    .animated-bg-svg {
        position: fixed;
        top: 0; left: 0; width: 100vw; height: 100vh;
        z-index: 0;
        pointer-events: none;
        opacity: 0.18;
    }
    main, nav, .container, .card, .modal, .dropdown-menu {
        position: relative;
        z-index: 1;
    }
    </style>
</head>
<body>
    <svg class="animated-bg-svg" viewBox="0 0 1920 1080" preserveAspectRatio="none">
        <defs>
            <linearGradient id="lineGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#bdbdbd"/>
                <stop offset="100%" stop-color="#f7f7f7"/>
            </linearGradient>
        </defs>
        <g>
            <path d="M0 200 Q600 300 1920 100" stroke="url(#lineGrad)" stroke-width="16" fill="none">
                <animate attributeName="d" dur="8s" repeatCount="indefinite"
                    values="M0 200 Q600 300 1920 100; M0 220 Q700 250 1920 180; M0 200 Q600 300 1920 100" />
            </path>
            <path d="M0 600 Q900 700 1920 500" stroke="url(#lineGrad)" stroke-width="12" fill="none">
                <animate attributeName="d" dur="10s" repeatCount="indefinite"
                    values="M0 600 Q900 700 1920 500; M0 650 Q1000 600 1920 600; M0 600 Q900 700 1920 500" />
            </path>
            <path d="M0 900 Q1200 1000 1920 900" stroke="url(#lineGrad)" stroke-width="8" fill="none">
                <animate attributeName="d" dur="12s" repeatCount="indefinite"
                    values="M0 900 Q1200 1000 1920 900; M0 950 Q1400 900 1920 950; M0 900 Q1200 1000 1920 900" />
            </path>
        </g>
                </svg>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Tesisat Market</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categories.index') }}">Kategoriler</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Giriş Yap</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Kayıt Ol</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart') }}">Sepet</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('orders') }}">Siparişlerim</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profile') }}">Profilim</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('plumber_requests.index') }}">Tesisatçı Çağır</a>
                        </li>
                        @if(auth()->check() && auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('plumber_requests.admin') }}">Admin Panel</a>
                        </li>
                        @endif
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                        @csrf
                                <button type="submit" class="nav-link btn btn-link">Çıkış Yap</button>
                    </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 