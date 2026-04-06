// Mengambil elemen form dari index.html
const formNotifikasi = document.getElementById('formNotifikasi');
const formLaporan = document.getElementById('formLaporan');

// ==========================================
// 1. LOGIKA FORM NOTIFIKASI (Di Landing Page)
// ==========================================
if (formNotifikasi) {
    formNotifikasi.addEventListener('submit', function(event) {
        event.preventDefault(); // Mencegah halaman refresh
        
        // Menampilkan pop-up alert
        alert(`Terima Kasih sudah mendaftar, mohon tunggu beberapa menit untuk mendapat notifikasi jadwal vaksin anda🤗`);
        
        // Mengosongkan form kembali
        formNotifikasi.reset();
    });
}

// ==========================================
// 2. LOGIKA FORM LAPORAN/FEEDBACK (Di Landing Page)
// ==========================================
if (formLaporan) {
    formLaporan.addEventListener('submit', function(event) {
        event.preventDefault(); 
        
        // Mengambil nama user dari input
        const nama = document.getElementById('namaLengkap').value;
        
        // Menampilkan notifikasi alert
        alert(`Terima kasih, ${nama}! Laporan feedback kamu terkait sistem imunisasi telah berhasil dikirim.`);
        
        // Mengosongkan form kembali setelah berhasil
        formLaporan.reset();
    });
}