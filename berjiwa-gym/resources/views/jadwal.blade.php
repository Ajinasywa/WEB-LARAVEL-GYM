<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berjiwa Gym - Jadwal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }
        .navbar {
            background-color: transparent;
            padding: 1.5rem 2rem;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 24px;
            color: #fff;
            text-decoration: none;
        }
        .nav-link {
            font-weight: 500;
            color: #fff;
            text-decoration: none;
            margin: 0 1.5rem;
            font-size: 16px;
            transition: color 0.3s ease;
        }
        .nav-link:hover {
            color: #ff0000;
        }
        .nav-link.active {
            color: #ff0000;
        }
        .auth-buttons {
            display: flex;
            gap: 1.5rem;
        }
        .auth-buttons a {
            text-decoration: none;
            color: #fff;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .auth-buttons a:hover {
            color: #ff0000;
        }
        .hero-section {
            height: 100vh;
            width: 100%;
            position: relative;
            background-image: url('jadwal.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
        }
        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        .hero-title {
            font-size: 72px;
            font-weight: bold;
            color: #fff;
            margin-bottom: 1rem;
            line-height: 1.2;
            text-transform: uppercase;
        }
        .hero-subtitle {
            font-size: 24px;
            color: #fff;
            margin-bottom: 2rem;
            font-weight: 500;
        }
        .btn-schedule {
            background: rgba(255, 255, 255, 0.9);
            color: #000;
            padding: 1rem 2.5rem;
            border-radius: 5px;
            font-size: 18px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            transition: all 0.3s ease;
            text-transform: uppercase;
            margin: 0 1rem;
        }
        .btn-schedule:hover {
            background: #fff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="d-flex justify-content-between align-items-center w-100">
            <a class="navbar-brand" href="{{ route('beranda') }}">BERJIWA GYM</a>
            <div class="d-flex align-items-center">
                <a class="nav-link" href="{{ route('beranda') }}">BERANDA</a>
                <a class="nav-link active" href="{{ route('jadwal') }}">JADWAL</a>
                <a class="nav-link" href="{{ route('membership') }}">PELATIH & MEMBERSHIP</a>
            </div>
            <div class="auth-buttons">
                @auth
                    <a href="{{ route('user.dashboard') }}" class="nav-link">{{ Auth::user()->name }}</a>
                @else
                    <a href="{{ route('login.selection') }}">LOGIN</a>
                    <a href="{{ route('register') }}">REGISTER</a>
                @endauth
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">JADWAL KELAS<br>MINGGUAN</h1>
            <p class="hero-subtitle">Lihat dan ikuti kelas favoritmu</p>
            <div>
                <a href="{{ route('jadwal.detail') }}" class="btn-schedule">LIHAT DETAIL KELAS</a>
                <a href="{{ route('membership') }}" class="btn-schedule">LIHAT MEMBERSHIP</a>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>