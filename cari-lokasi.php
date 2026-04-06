<?php
session_start();
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Lokasi Vaksin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f4f7f6] font-sans">

    <nav class="bg-[#003366] text-white p-4 shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-4">
            <h1 class="text-xl font-bold text-[#00a2ff]">Sistem Reminder</h1>
            <a href="dashboard.php" class="text-sm hover:text-[#00a2ff] transition">Kembali ke Dashboard</a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-6 lg:p-10">
        
        <div class="bg-white p-8 rounded-2xl shadow-sm mb-10 text-center">
            <h2 class="text-3xl font-bold text-[#003366] mb-4">Cari Lokasi Fasilitas Kesehatan</h2>
            <p class="text-gray-500 mb-6">Temukan rumah sakit atau klinik terdekat untuk jadwal imunisasi Anda.</p>
            
            <div class="flex flex-col md:flex-row gap-4 max-w-3xl mx-auto">
                <input type="text" placeholder="Masukkan nama kota atau kecamatan..." class="flex-1 px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-[#00a2ff] focus:ring-1 focus:ring-[#00a2ff]">
                <select class="px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-[#00a2ff] bg-white">
                    <option>Semua Kategori</option>
                    <option>Anak-anak</option>
                    <option>Dewasa</option>
                </select>
                <button class="bg-[#00a2ff] text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-600 transition shadow-md">
                    Cari
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                <img src="https://cms.tzuchihospital.co.id/storage/photos/13/rs%20pik.jpg" alt="Klinik" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xl font-bold text-gray-800">RS Harapan Sehat</h3>
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded">Buka</span>
                    </div>
                    <p class="text-gray-500 text-sm mb-4">Jl. Sudirman No. 123, Kota Pusat</p>
                    <div class="border-t border-gray-100 pt-4 flex justify-between items-center">
                        <span class="text-xs text-gray-400">Vaksin Anak & Dewasa</span>
                        <a href="#" class="text-[#00a2ff] text-sm font-semibold hover:underline">Pilih Jadwal &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                    <span class="text-gray-400">Foto Klinik</span>
                </div>
                <div class="p-6">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xl font-bold text-gray-800">Klinik Kasih Ibu</h3>
                        <span class="bg-red-100 text-red-700 text-xs font-bold px-2 py-1 rounded">Tutup</span>
                    </div>
                    <p class="text-gray-500 text-sm mb-4">Jl. Melati No. 45, Timur Kota</p>
                    <div class="border-t border-gray-100 pt-4 flex justify-between items-center">
                        <span class="text-xs text-gray-400">Khusus Anak & Balita</span>
                        <button disabled class="text-gray-400 text-sm font-semibold cursor-not-allowed">Pilih Jadwal &rarr;</button>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script src="main.js"></script>
</body>
</html>