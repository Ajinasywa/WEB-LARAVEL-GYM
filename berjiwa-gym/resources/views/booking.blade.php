<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Booking Kelas - Berjiwa Gym</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .booking-form {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .form-input {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px;
            width: 100%;
            transition: all 0.3s ease;
        }
        .form-input:focus {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
            outline: none;
        }
        .btn-primary {
            background-color: #dc2626;
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #b91c1c;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background-color: #f3f4f6;
            color: #374151;
            padding: 12px 24px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background-color: #e5e7eb;
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-bold text-red-600">BERJIWA</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="booking-form p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Formulir Booking Kelas</h1>
                <p class="text-gray-600">Silakan isi formulir di bawah ini untuk melakukan booking kelas</p>
            </div>

            <form method="POST" action="{{ route('booking.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" class="form-input" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" class="form-input" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                        <input type="tel" name="phone" class="form-input" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelas</label>
                        <select name="class_type" class="form-input" required>
                            <option value="">Pilih Kelas</option>
                            <option value="HIIT">HIIT</option>
                            <option value="Zumba">Zumba</option>
                            <option value="Yoga">Yoga</option>
                            <option value="Cardio">Cardio</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pelatih</label>
                        <select name="instructor" class="form-input" required>
                            <option value="">Pilih Pelatih</option>
                            <option value="Aji Nasywa - Cardio">Aji Nasywa - Spesialis Cardio</option>
                            <option value="Aji Nasywa - Zumba">Aji Nasywa - Spesialis Zumba</option>
                            <option value="Reyhan Aulia - Cardio">Reyhan Aulia - Spesialis Cardio</option>
                            <option value="Reyhan Aulia - HIIT">Reyhan Aulia - Spesialis HIIT</option>
                            <option value="Zahra Dea - Yoga">Zahra Dea - Spesialis Yoga</option>
                            <option value="Zahra Dea - HIIT">Zahra Dea - Spesialis HIIT</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Hari</label>
                        <select name="day" class="form-input" required>
                            <option value="">Pilih Hari</option>
                            <option value="Senin">Senin</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Minggu">Minggu</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Waktu</label>
                        <select name="time" class="form-input" required>
                            <option value="">Pilih Waktu</option>
                            <option value="09:00">09:00</option>
                            <option value="13:00">13:00</option>
                            <option value="17:00">17:00</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Membership</label>
                        <select name="membership_type" class="form-input" required>
                            <option value="">Pilih Membership</option>
                            <option value="1_bulan">1 Bulan - 300K (Free Milk Protein & Blanket GYM)</option>
                            <option value="3_bulan">3 Bulan - 500K (Free Milk Protein 2 & Blanket GYM 1)</option>
                            <option value="7_bulan">7 Bulan - 800K (Free Milk Protein 3 & Blanket GYM 2)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Transfer</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                        <div class="space-y-1 text-center">
                            <div id="preview" class="hidden mb-4">
                                <img id="preview-image" class="mx-auto h-32 w-auto" src="" alt="Preview">
                                <p class="text-sm text-green-600 mt-2">✓ Foto berhasil diunggah</p>
                            </div>
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <label for="payment_proof" class="relative cursor-pointer bg-white rounded-md font-medium text-red-600 hover:text-red-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-red-500">
                                    <span>Upload bukti transfer</span>
                                    <input id="payment_proof" name="payment_proof" type="file" class="sr-only" accept="image/*" required onchange="previewImage(this)">
                                </label>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Tambahan</label>
                    <textarea name="notes" class="form-input" rows="4"></textarea>
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="/user/dashboard" class="btn-secondary">Kembali</a>
                    <button type="submit" class="btn-primary">Booking Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</body>
<script>
function previewImage(input) {
    const preview = document.getElementById('preview');
    const previewImg = document.getElementById('preview-image');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.classList.remove('hidden');
        }
        
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.classList.add('hidden');
        previewImg.src = '';
    }
}
</script>
</html>