<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Berjiwa Admin</title>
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
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar">
        <div class="px-3 mb-4">
            <h4>BERJIWA <span class="badge bg-danger">ADMIN</span></h4>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class='bx bxs-dashboard'></i> Dashboard
            </a>
            <a class="nav-link {{ Request::is('admin/content/home') ? 'active' : '' }}" href="{{ route('admin.content.home') }}">
                <i class='bx bxs-home'></i> Edit Halaman Utama
            </a>
            <a class="nav-link {{ Request::is('admin/content/membership') ? 'active' : '' }}" href="{{ route('admin.content.membership') }}">
                <i class='bx bxs-card'></i> Edit Membership
            </a>
            <a class="nav-link {{ Request::is('admin/content/schedule') ? 'active' : '' }}" href="{{ route('admin.content.schedule') }}">
                <i class='bx bxs-calendar'></i> Edit Jadwal
            </a>
            <a class="nav-link {{ Request::is('admin/content/trainers') ? 'active' : '' }}" href="{{ route('admin.content.trainers') }}">
                <i class='bx bxs-user-detail'></i> Edit Trainer
            </a>
            <form action="{{ route('admin.logout') }}" method="POST" class="mt-auto">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent">
                    <i class='bx bxs-log-out'></i> Logout
                </button>
            </form>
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

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html> 