<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berjiwa Gym - Detail Jadwal</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', Arial, sans-serif;
            background: url('/jadwal.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }
        .overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255,255,255,0.7);
            z-index: 1;
        }
        .container {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            padding: 32px 40px 0 40px;
            font-weight: bold;
            font-size: 26px;
        }
        .navbar .brand {
            margin-right: 60px;
            font-size: 28px;
            letter-spacing: 1px;
        }
        .navbar .nav {
            display: flex;
            gap: 40px;
            font-size: 20px;
        }
        .navbar .nav a {
            color: black;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.2s;
        }
        .navbar .nav a.active {
            color: #F53003;
            text-decoration: underline;
        }
        .navbar .auth {
            margin-left: auto;
            display: flex;
            gap: 24px;
            font-size: 18px;
        }
        .navbar .auth a {
            color: black;
            text-decoration: none;
            font-weight: bold;
        }
        .schedule-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin: 40px 0;
            padding: 0 20px;
        }
        .schedule-section h2 {
            font-family: 'Montserrat', Arial, sans-serif;
            font-size: 48px;
            font-weight: 900;
            margin-bottom: 10px;
            margin-top: 0;
            letter-spacing: 2px;
        }
        .schedule-section .subtitle {
            font-size: 20px;
            margin-bottom: 40px;
            font-weight: 500;
        }
        .schedule-table {
            border-collapse: separate;
            border-spacing: 0;
            margin: 0 auto 32px auto;
            background: rgba(255,255,255,0.95);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-radius: 16px;
            overflow: hidden;
            width: auto;
        }
        .schedule-table th, .schedule-table td {
            padding: 20px 30px;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            border: none;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            border-right: 1px solid rgba(0,0,0,0.1);
        }
        .schedule-table th {
            background: #F53003;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 18px;
            padding: 24px 30px;
        }
        .schedule-table th:first-child {
            background: #222;
        }
        .schedule-table tr:last-child td {
            border-bottom: none;
        }
        .schedule-table td:last-child,
        .schedule-table th:last-child {
            border-right: none;
        }
        .schedule-table tr:nth-child(even) {
            background: rgba(255,255,255,0.98);
        }
        .schedule-table tr:hover td {
            background: rgba(245,48,3,0.05);
            transition: background 0.2s;
        }
        .schedule-table td:first-child {
            background: #222;
            color: #fff;
            font-weight: 900;
        }
        .schedule-table .class-type {
            font-weight: 900;
            color: #F53003;
        }
        .schedule-table .slots {
            background: #f8f8f8;
            font-weight: 900;
            color: #222;
        }
        .booking-btn {
            background: #F53003;
            color: #fff;
            border: none;
            border-radius: 16px;
            padding: 20px 48px;
            font-size: 22px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(245,48,3,0.2);
            transition: all 0.3s ease;
            margin: 40px 0;
        }
        .booking-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(245,48,3,0.3);
        }
        .note {
            font-size: 24px;
            font-weight: bold;
            margin: 0 0 40px 0;
            text-align: center;
            color: #222;
        }
        .back-btn {
            position: absolute;
            top: 120px;
            left: 40px;
            background: #fff;
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .back-btn:hover {
            background: #F53003;
            color: #fff;
            transform: translateX(-2px);
        }
        @media (max-width: 1200px) {
            .schedule-table { font-size: 18px; }
            .schedule-table th, .schedule-table td { padding: 16px 24px; }
        }
        @media (max-width: 900px) {
            .schedule-section h2 { font-size: 32px; }
            .schedule-table { font-size: 16px; }
            .schedule-table th, .schedule-table td { padding: 12px 16px; }
            .back-btn { position: static; margin: 20px auto; }
            .booking-btn { padding: 16px 32px; font-size: 20px; }
        }
    </style>
</head>
<body>
    <div class="overlay"></div>
    <div class="container">
        <div class="navbar">
            <span class="brand">BERJIWA GYM</span>
            <div class="nav">
                <a href="/">BERANDA</a>
                <a href="/jadwal" class="active">JADWAL</a>
                <a href="/membership">PELATIH & MEMBERSHIP</a>
            </div>
            <div class="auth">
                @auth
                    <a href="/user/dashboard" class="user-profile">
                        <div class="profile-icon">{{ substr(Auth::user()->name, 0, 1) }}</div>
                        <span>{{ Auth::user()->name }}</span>
                    </a>
                @else
                    <a href="/login" class="auth-btn">LOGIN</a>
                    <a href="/register" class="auth-btn">REGISTER</a>
                @endauth
            </div>

            <style>
                .auth .user-profile {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    background: rgba(245, 48, 3, 0.1);
                    padding: 8px 16px;
                    border-radius: 50px;
                    transition: all 0.3s ease;
                }
                .auth .user-profile:hover {
                    background: rgba(245, 48, 3, 0.2);
                }
                .auth .profile-icon {
                    width: 32px;
                    height: 32px;
                    background: #F53003;
                    color: white;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-weight: bold;
                    font-size: 16px;
                }
                .auth .auth-btn {
                    padding: 8px 24px;
                    border-radius: 50px;
                    transition: all 0.3s ease;
                    border: 2px solid transparent;
                }
                .auth .auth-btn:hover {
                    border-color: #F53003;
                    color: #F53003;
                }
            </style>
        </div>
        <button class="back-btn" onclick="window.location.href='/jadwal'">← Kembali</button>
        <div class="schedule-section">
            <h2>Tabel Jadwal Mingguan</h2>
            <div class="subtitle">SENIN - MINGGU</div>
            <table class="schedule-table">
                <tr>
                    <th>Jam</th>
                    <th>Senin</th>
                    <th>Rabu</th>
                    <th>Jumat</th>
                    <th>Minggu</th>
                    <th>Slot</th>
                </tr>
                <tr>
                    <td>09.00</td>
                    <td class="class-type">HIIT</td>
                    <td class="class-type">Zumba</td>
                    <td class="class-type">Yoga</td>
                    <td class="class-type">Cardio</td>
                    <td class="slots">30</td>
                </tr>
                <tr>
                    <td>13.00</td>
                    <td class="class-type">Yoga</td>
                    <td class="class-type">HIIT</td>
                    <td class="class-type">Zumba</td>
                    <td class="class-type">Cardio</td>
                    <td class="slots">30</td>
                </tr>
                <tr>
                    <td>17.00</td>
                    <td class="class-type">Yoga</td>
                    <td class="class-type">Zumba</td>
                    <td class="class-type">HIIT</td>
                    <td class="class-type">Cardio</td>
                    <td class="slots">30</td>
                </tr>
            </table>
            <div class="slot">
                <a href="/booking" class="booking-btn">Booking Kelas</a>
            </div>
        </div>
        <div class="note">
            Jadwal dapat berubah sewaktu-waktu. Silakan cek kembali sebelum hadir.
        </div>
    </div>
</body>
</html>