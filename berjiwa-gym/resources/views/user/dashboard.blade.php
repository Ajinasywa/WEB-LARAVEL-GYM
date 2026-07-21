<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Berjiwa Gym</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .nav-link {
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            background-color: #fef2f2;
            color: #dc2626;
        }
        .nav-link.active {
            background-color: #dc2626;
            color: white;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        .user-badge {
            background-color: #3b82f6;
            color: white;
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            margin-left: 8px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-bold text-red-600">BERJIWA</a>
                    <span class="user-badge">MEMBER</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Halo, {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row">
            <!-- Sidebar Navigation -->
            <div class="w-full md:w-1/4 mb-6 md:mb-0 pr-0 md:pr-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Menu Member</h2>
                    <ul>
                        <li class="mb-2">
                            <a href="/user/dashboard" class="nav-link active block px-4 py-2 rounded-md">Dashboard</a>
                        </li>
                        <li class="mb-2">
                            <a href="/jadwal" class="nav-link block px-4 py-2 rounded-md">Jadwal Kelas</a>
                        </li>
                        <li class="mb-2">
                            <a href="/booking" class="nav-link block px-4 py-2 rounded-md">Booking Kelas</a>
                        </li>
                        <li class="mb-2">
                            <a href="/membership" class="nav-link block px-4 py-2 rounded-md">Membership</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="w-full md:w-3/4">
                <h1 class="text-2xl font-bold text-gray-900 mb-6">Dashboard Member</h1>

                <!-- Welcome Card -->
                <div class="card bg-white p-6 rounded-lg shadow mb-6">
                    <h2 class="text-xl font-semibold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h2>
                    <p class="text-gray-600">Selamat datang di dashboard member Berjiwa Gym. Dari sini, Anda dapat melihat jadwal kelas, melakukan booking, dan melihat informasi membership Anda.</p>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="card bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Kelas Terdaftar</p>
                                <p class="text-2xl font-bold">{{ $registeredClassCount }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Status Membership</p>
                                @if($membershipActive)
                                    <p class="text-2xl font-bold text-green-600">Aktif</p>
                                    <p class="text-sm text-gray-600">Sisa {{ $remainingDays }} hari</p>
                                @else
                                    <p class="text-2xl font-bold text-gray-600">Tidak Aktif</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Profil</p>
                                <p class="text-2xl font-bold">Lengkap</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Classes -->
                <div class="card bg-white p-6 rounded-lg shadow mb-6">
                    <h2 class="text-xl font-semibold mb-4">Kelas Mendatang</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr>
                                    <th class="py-3 px-4 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kelas</th>
                                    <th class="py-3 px-4 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jadwal</th>
                                    <th class="py-3 px-4 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Instruktur</th>
                                    <th class="py-3 px-4 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($upcomingBookings as $booking)
                                    <tr>
                                        <td class="py-4 px-4 text-sm">{{ $booking['nama_kelas'] }}</td>
                                        <td class="py-4 px-4 text-sm">{{ $booking['jadwal'] }}</td>
                                        <td class="py-4 px-4 text-sm">{{ $booking['instruktur'] }}</td>
                                        <td class="py-4 px-4 text-sm">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $booking['status'] === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                {{ ucfirst($booking['status']) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 px-4 text-sm text-gray-500 text-center">Belum ada kelas yang terdaftar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
