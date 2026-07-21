<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Berjiwa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet">
    <style>
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: #343a40;
            padding-top: 20px;
            color: white;
            z-index: 1000;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .nav-link {
            color: rgba(255,255,255,.8);
            padding: 10px 20px;
        }
        .nav-link:hover {
            color: white;
            background: rgba(255,255,255,.1);
        }
        .nav-link.active {
            background: #dc3545;
            color: white;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,.1);
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .table th {
            background-color: #f8f9fa;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="px-3 mb-4">
            <h4>BERJIWA <span class="badge bg-danger">ADMIN</span></h4>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link active" href="{{ route('admin.dashboard') }}">
                <i class='bx bxs-dashboard'></i> Dashboard
            </a>
            <a class="nav-link" href="{{ route('admin.content.schedule') }}">
                <i class='bx bxs-calendar'></i> Jadwal Kelas
            </a>
            <a class="nav-link" href="{{ route('admin.content.trainers') }}">
                <i class='bx bxs-user-detail'></i> Trainer
            </a>
            <a class="nav-link" href="{{ route('admin.content.membership') }}">
                <i class='bx bxs-card'></i> Membership
            </a>
            <a class="nav-link" href="{{ url('/admin/logout') }}">
                <i class='bx bxs-log-out'></i> Logout
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row mb-4">
                <div class="col">
                    <h2>Dashboard</h2>
                    <p class="text-muted">Selamat datang kembali, {{ Auth::guard('admin')->user()->name }}!</p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Member</h5>
                            <h2 class="mb-0">{{ $totalMembers ?? 0 }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">Booking Aktif</h5>
                            <h2 class="mb-0">{{ $activeBookings ?? 0 }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Kelas</h5>
                            <h2 class="mb-0">{{ $totalClasses ?? 0 }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Trainer</h5>
                            <h2 class="mb-0">{{ $totalTrainers ?? 0 }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="card mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Booking Terbaru</h5>
                    <a href="#" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Kelas</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentBookings ?? [] as $booking)
                                <tr>
                                    <td>{{ $booking->user?->name ?? '-' }}</td>
                                    <td>{{ $booking->class_name ?? '-' }}</td>
                                    <td>{{ $booking->date ?? '-' }}</td>
                                    <td>
                                        <span class="status-badge bg-{{ $booking->status_color ?? 'secondary' }}">
                                            {{ $booking->status ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-outline-primary">Detail</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada booking</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Today's Schedule -->
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Jadwal Hari Ini</h5>
                    <a href="{{ route('admin.content.schedule') }}" class="btn btn-sm btn-outline-primary">Kelola Jadwal</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kelas</th>
                                    <th>Trainer</th>
                                    <th>Waktu</th>
                                    <th>Kapasitas</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($todaySchedule ?? [] as $schedule)
                                <tr>
                                    <td>{{ $schedule->class_name ?? '-' }}</td>
                                    <td>{{ $schedule->trainer?->name ?? '-' }}</td>
                                    <td>{{ $schedule->time ?? '-' }}</td>
                                    <td>{{ ($schedule->booked_count ?? 0) }}/{{ $schedule->capacity ?? 0 }}</td>
                                    <td>
                                        @if($schedule->is_full ?? false)
                                            <span class="status-badge bg-danger">Penuh</span>
                                        @else
                                            <span class="status-badge bg-success">Tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada kelas hari ini</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>