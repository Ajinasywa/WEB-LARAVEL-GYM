<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Jenis Login - BERJIWA GYM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        body {
            min-height: 100vh;
            background-color: #fff;
            font-family: 'Inter', sans-serif;
        }
        .navbar {
            padding: 1rem 2rem;
            background: white;
            border-bottom: 1px solid #eee;
        }
        .navbar-brand {
            color: #dc3545;
            font-weight: bold;
            font-size: 24px;
            text-decoration: none;
        }
        .login-container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 2rem 1rem;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 2rem;
        }
        .login-option {
            display: block;
            text-decoration: none;
            color: inherit;
            padding: 2rem;
            border-radius: 15px;
            height: 100%;
            transition: transform 0.2s;
        }
        .login-option:hover {
            transform: translateY(-5px);
            color: inherit;
        }
        .login-option.admin {
            background-color: #fff5f5;
            border: 1px solid #dc3545;
        }
        .login-option.member {
            background-color: #f0f4ff;
            border: 1px solid #0d6efd;
        }
        .icon-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }
        .admin .icon-circle {
            background-color: #dc3545;
            color: white;
        }
        .member .icon-circle {
            background-color: #0d6efd;
            color: white;
        }
        .login-link {
            display: inline-flex;
            align-items: center;
            margin-top: 1rem;
            font-weight: 500;
        }
        .admin .login-link {
            color: #dc3545;
        }
        .member .login-link {
            color: #0d6efd;
        }
        .register-link {
            color: #dc3545;
            text-decoration: none;
            font-weight: 500;
        }
        .register-link:hover {
            text-decoration: underline;
            color: #dc3545;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('beranda') }}" class="navbar-brand">BERJIWA</a>
    </nav>

    <div class="login-container">
        <div class="login-card">
            <h2 class="text-center mb-2">Pilih Jenis Login</h2>
            <p class="text-center text-muted mb-4">Silakan pilih jenis akun untuk melanjutkan</p>

            <div class="row g-4">
                <div class="col-md-6">
                    <a href="{{ route('admin.login') }}" class="login-option admin">
                        <div class="icon-circle">
                            <i class='bx bx-shield-quarter' style="font-size: 24px;"></i>
                        </div>
                        <h4>Admin</h4>
                        <p class="text-muted mb-3">Login sebagai administrator untuk mengelola sistem, pengguna, dan konten.</p>
                        <div class="login-link">
                            Masuk
                            <i class='bx bx-right-arrow-alt ms-2' style="font-size: 20px;"></i>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('login') }}" class="login-option member">
                        <div class="icon-circle">
                            <i class='bx bx-user' style="font-size: 24px;"></i>
                        </div>
                        <h4>Member</h4>
                        <p class="text-muted mb-3">Login sebagai member untuk mengakses layanan, booking kelas, dan melihat jadwal.</p>
                        <div class="login-link">
                            Masuk
                            <i class='bx bx-right-arrow-alt ms-2' style="font-size: 20px;"></i>
                        </div>
                    </a>
                </div>
            </div>

            <div class="text-center mt-4">
                <p class="mb-0">Belum punya akun? <a href="{{ route('register') }}" class="register-link">Register</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 