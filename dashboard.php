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
    <title>Dashboard - Sistem Reminder</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f4f7f6] font-sans flex h-screen overflow-hidden">

    <aside class="hidden md:flex flex-col w-64 bg-[#003366] text-white shadow-lg">
        <div class="p-6 border-b border-blue-800">
            <h2 class="text-xl font-bold text-[#00a2ff]">Sistem Reminder</h2>
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="dashboard.php" class="block px-4 py-3 bg-white/10 rounded-lg text-white font-medium border-l-4 border-[#00a2ff]">Dashboard</a>
            <a href="#" class="block px-4 py-3 text-gray-300 hover:bg-white/5 hover:text-white rounded-lg transition">Jadwal Saya</a>
            <a href="cari-lokasi.php" class="block px-4 py-3 text-gray-300 hover:bg-white/5 hover:text-white rounded-lg transition">Cari Lokasi</a>
        </nav>

        <div class="p-4 border-t border-blue-800">
            <a href="Project/logout.php" class="block px-4 py-2 text-sm text-gray-300 hover:text-white transition">Keluar</a> 
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-6 lg:p-10">
        <header class="mb-8 flex justify-between items-center">
            <div>
                <h1 id="sapaanUser" class="text-3xl font-bold text-[#003366]">Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?>! 👋</h1>
                <p class="text-gray-500 mt-1">Berikut adalah ringkasan jadwal imunisasi Anda.</p>
            </div>
        </header>

        <div class="p-4 border-t border-blue-800">
            <a href="Project/logout.php" id="btnLogout" class="block px-4 py-2 text-sm text-gray-300 hover:text-white transition">Keluar</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-[#00a2ff] hover:shadow-md transition">
                <p class="text-sm text-gray-500 font-medium">Jadwal Terdekat</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">12 April 2026</h3>
                <p class="text-sm text-[#00a2ff] mt-2 font-semibold">Vaksin Booster Dewasa</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500 hover:shadow-md transition">
                <p class="text-sm text-gray-500 font-medium">Vaksin Selesai</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">4 Vaksin</h3>
                <p class="text-sm text-green-500 mt-2 font-semibold">Tahun ini</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-purple-500 hover:shadow-md transition">
                <p class="text-sm text-gray-500 font-medium">Anggota Terdaftar</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">3 Orang</h3>
                <p class="text-sm text-purple-500 mt-2 font-semibold">Keluarga Anda</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-[#003366]">Riwayat & Jadwal</h3>
            </div>
            <div class="p-6 text-center text-gray-500">
                ©Copyright 2026
            </div>
        </div>
    </main>

    <script src="main.js"></script>
</body>
</html>