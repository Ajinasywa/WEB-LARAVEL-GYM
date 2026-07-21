<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berjiwa Gym - Pelatih & Membership</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', Arial, sans-serif;
            background: #000;
            color: white;
        }
        .container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            background-color: transparent;
            padding: 1.5rem 2rem;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        .page-title {
            font-size: 48px;
            font-weight: bold;
            color: #fff;
            text-align: center;
            margin-top: 120px;
            margin-bottom: 60px;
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
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
        }
        .membership-title {
            font-family: 'Montserrat', Arial, sans-serif;
            font-size: 48px;
            font-weight: 900;
            margin-bottom: 40px;
            text-align: center;
        }
        .membership-packages {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
        }
        .package {
            background: #111;
            border-radius: 10px;
            padding: 30px;
            width: 300px;
            text-align: center;
            margin-bottom: 30px;
        }
        .package h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .package .price {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .package .benefits {
            font-size: 16px;
            margin-bottom: 20px;
            line-height: 1.4;
        }
        .trainer-section {
            margin-top: 60px;
            text-align: center;
            width: 100%;
        }
        .trainer-info {
            margin-bottom: 30px;
            font-size: 18px;
        }
        .trainer-button {
            background: white;
            color: black;
            border: none;
            padding: 12px 30px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .trainer-button:hover {
            background: #F53003;
            color: white;
        }
        /* Styling untuk bagian pelatih */
        .pelatih-section {
            width: 100%;
            max-width: 1200px;
            margin-top: 80px;
            padding: 20px;
        }
        .pelatih-title {
            font-family: 'Montserrat', Arial, sans-serif;
            font-size: 36px;
            font-weight: 900;
            margin-bottom: 40px;
            text-align: center;
        }
        .pelatih-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 40px;
        }
        .pelatih-card {
            background: #111;
            border-radius: 10px;
            overflow: hidden;
            width: 300px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .pelatih-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }
        .pelatih-info {
            padding: 20px;
            text-align: center;
        }
        .pelatih-name {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .pelatih-specialty {
            font-size: 16px;
            color: #F53003;
            margin-bottom: 15px;
        }
        .pelatih-description {
            font-size: 14px;
            line-height: 1.5;
            color: #ccc;
        }
        @media (max-width: 768px) {
            .membership-packages {
                flex-direction: column;
                align-items: center;
            }
            .navbar {
                flex-direction: column;
                align-items: flex-start;
                padding: 20px;
            }
            .navbar .brand {
                margin-bottom: 10px;
            }
            .navbar .nav {
                gap: 20px;
            }
            .navbar .auth {
                margin-left: 0;
                margin-top: 10px;
            }
            .pelatih-container {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="d-flex justify-content-between align-items-center w-100">
            <a class="navbar-brand" href="{{ route('beranda') }}">BERJIWA GYM</a>
            <div class="d-flex align-items-center">
                <a class="nav-link" href="{{ route('beranda') }}">BERANDA</a>
                <a class="nav-link" href="{{ route('jadwal') }}">JADWAL</a>
                <a class="nav-link active" href="{{ route('membership') }}">PELATIH & MEMBERSHIP</a>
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

    <div class="container">
        <h1 class="page-title">FITNESS MEMBERSHIP</h1>
        <div class="main-content">
            <div class="membership-packages">
                <div class="package">
                    <h2>1 Bulan</h2>
                    <div class="price">300K</div>
                    <div class="benefits">(Free Milk Protein & Blanket GYM)</div>
                </div>
                
                <div class="package">
                    <h2>3 Bulan</h2>
                    <div class="price">500K</div>
                    <div class="benefits">(Free Milk Protein 2 & Blanket GYM 1)</div>
                </div>
                
                <div class="package">
                    <h2>7 Bulan</h2>
                    <div class="price">800K</div>
                    <div class="benefits">(Free Milk Protein 3 & Blanket GYM 2)</div>
                </div>
            </div>
            
            <div class="trainer-section">
                <div class="trainer-info">INFO TERKAIT PELATIH DIBAWAH INI</div>
                <a href="#pelatih"><button class="trainer-button">PELATIH</button></a>
            </div>
            
            <div id="pelatih" class="pelatih-section">
                <div class="pelatih-title">PELATIH PROFESIONAL KAMI</div>
                
                <div class="pelatih-container">
                    <div class="pelatih-card">
                        <img src="/membership1.jpg" alt="Pelatih 1" class="pelatih-image">
                        <div class="pelatih-info">
                            <div class="pelatih-name">Aji Nasywa</div>
                            <div class="pelatih-specialty">Spesialis Cardio & Zumba</div>
                            <div class="pelatih-description">
                                Memiliki pengalaman lebih dari 10 tahun di dunia cardio dan Zumba, dengan rekam jejak yang solid dalam membentuk gaya hidup sehat dan aktif. Meraih gelar Juara Mr. Indonesia 2018, serta telah sukses membimbing ratusan klien mencapai transformasi tubuh dan kebugaran yang optimal.
                            </div>
                        </div>
                    </div>
                    
                    <div class="pelatih-card">
                        <img src="/membership2.jpg" alt="Pelatih 2" class="pelatih-image">
                        <div class="pelatih-info">
                            <div class="pelatih-name">Reyhan Aulia</div>
                            <div class="pelatih-specialty">Spesialis Cardio & HIIT</div>
                            <div class="pelatih-description">
                                Spesialis dalam olahraga cardio dan High-Intensity Interval Training HIIT dengan sertifikasi internasional. Menggunakan pendekatan personal dan terarah untuk membantu Anda mencapai target kebugaran secara efektif dan berkelanjutan.
                            </div>
                        </div>
                    </div>
                    
                    <div class="pelatih-card">
                        <img src="/membership3.jpg" alt="Pelatih 3" class="pelatih-image">
                        <div class="pelatih-info">
                            <div class="pelatih-name">Zahra Dea</div>
                            <div class="pelatih-specialty">Spesialis Yoga & HIIT</div>
                            <div class="pelatih-description">
                                Seorang pakar dalam bidang olahraga Yoga dan High-Intensity Interval Training (HIIT) dengan latar belakang pendidikan di bidang Ilmu Gizi. Memiliki pengalaman luas dalam merancang program latihan yang terintegrasi dengan prinsip-prinsip nutrisi optimal, guna meningkatkan performa dan pemulihan atlet. Telah melatih atlet-atlet profesional dari berbagai cabang olahraga, dengan pendekatan holistik yang memadukan kekuatan fisik, fleksibilitas, dan keseimbangan nutrisi untuk mencapai performa puncak.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>