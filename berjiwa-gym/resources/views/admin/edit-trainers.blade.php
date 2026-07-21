<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Trainers - Berjiwa Gym</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            background-color: #1a202c;
            color: white;
            min-height: 100vh;
        }
        .sidebar-link {
            padding: 1rem;
            display: block;
            color: #cbd5e0;
            transition: all 0.3s;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background-color: #2d3748;
            color: white;
        }
        .content-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .form-input {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px;
            width: 100%;
            transition: all 0.3s ease;
        }
        .form-input:focus {
            border-color: #4a5568;
            box-shadow: 0 0 0 3px rgba(74, 85, 104, 0.1);
            outline: none;
        }
        .form-textarea {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px;
            width: 100%;
            transition: all 0.3s ease;
            min-height: 100px;
        }
        .form-textarea:focus {
            border-color: #4a5568;
            box-shadow: 0 0 0 3px rgba(74, 85, 104, 0.1);
            outline: none;
        }
    </style>
</head>
<body class="flex">
    <!-- Sidebar -->
    <div class="sidebar w-64 fixed h-full">
        <div class="p-4 flex items-center border-b border-gray-700">
            <span class="text-xl font-bold text-white">BERJIWA ADMIN</span>
        </div>
        <nav class="mt-4">
            <a href="/admin/dashboard" class="sidebar-link">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                    </svg>
                    Dashboard
                </div>
            </a>
            <a href="/admin/jadwal" class="sidebar-link">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                    </svg>
                    Jadwal Kelas
                </div>
            </a>
            <a href="/admin/membership" class="sidebar-link">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
                    </svg>
                    Membership
                </div>
            </a>
            <a href="/admin/trainers" class="sidebar-link active">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
                    </svg>
                    Trainers
                </div>
            </a>
            <a href="/admin/bookings" class="sidebar-link">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5 4a3 3 0 00-3 3v6a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3H5zm-1 9v-1h5v2H5a1 1 0 01-1-1zm7 1h4a1 1 0 001-1v-1h-5v2zm0-4h5V8h-5v2zM9 8H4v2h5V8z" clip-rule="evenodd" />
                    </svg>
                    Bookings
                </div>
            </a>
            <div class="border-t border-gray-700 my-4"></div>
            <a href="/logout" class="sidebar-link">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 001 1h12a1 1 0 001-1V4a1 1 0 00-1-1H3zm1 2h10v10H4V5zm4 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd" />
                    </svg>
                    Logout
                </div>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="ml-64 flex-1 p-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Edit Trainers</h1>
            <a href="/admin/dashboard" class="px-4 py-2 bg-gray-200 rounded-lg text-gray-700 hover:bg-gray-300 transition">Kembali ke Dashboard</a>
        </div>

        @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
            <p>{{ session('success') }}</p>
        </div>
        @endif

        <div class="content-card p-6 mb-8">
            <h2 class="text-xl font-bold mb-4">Data Trainer</h2>
            <form action="/admin/edit/trainers" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-6">
                    <!-- Trainer 1 -->
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-medium text-lg mb-3">Pelatih 1</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                                <input type="text" name="trainer1_name" class="form-input" value="Aji Nasywa" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Spesialisasi</label>
                                <input type="text" name="trainer1_specialty" class="form-input" value="Spesialis Fitness & Bodybuilding" required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                                <textarea name="trainer1_description" class="form-textarea" required>Berpengalaman lebih dari 10 tahun dalam dunia fitness dan bodybuilding. Juara kompetisi Mr. Indonesia 2018 dan telah melatih ratusan klien dengan hasil yang memuaskan.</textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                                <div class="flex items-center space-x-4">
                                    <img src="/membership1.jpg" alt="Pelatih 1" class="w-24 h-24 object-cover rounded">
                                    <input type="file" name="trainer1_image" class="form-input">
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah foto</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pelatih 2 -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-medium text-lg mb-3">Pelatih 2</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                                <input type="text" name="trainer2_name" class="form-input" value="Reyhan Aulia" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Spesialisasi</label>
                                <input type="text" name="trainer2_specialty" class="form-input" value="Spesialis Cardio & Weight Loss" required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                                <textarea name="trainer2_description" class="form-textarea" required>Ahli dalam program penurunan berat badan dan cardio fitness. Bersertifikat internasional dan memiliki pendekatan personal untuk membantu Anda mencapai target kebugaran.</textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                                <div class="flex items-center space-x-4">
                                    <img src="/membership2.jpg" alt="Pelatih 2" class="w-24 h-24 object-cover rounded">
                                    <input type="file" name="trainer2_image" class="form-input">
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah foto</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pelatih 3 -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-medium text-lg mb-3">Pelatih 3</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                                <input type="text" name="trainer3_name" class="form-input" value="Zahra Dea" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Spesialisasi</label>
                                <input type="text" name="trainer3_specialty" class="form-input" value="Spesialis Nutrisi & Strength Training" required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                                <textarea name="trainer3_description" class="form-textarea" required>Pakar dalam bidang nutrisi olahraga dan strength training. Memiliki latar belakang pendidikan di bidang ilmu gizi dan telah melatih atlet-atlet profesional.</textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                                <div class="flex items-center space-x-4">
                                    <img src="/membership3.jpg" alt="Pelatih 3" class="w-24 h-24 object-cover rounded">
                                    <input type="file" name="trainer3_image" class="form-input">
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah foto</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>