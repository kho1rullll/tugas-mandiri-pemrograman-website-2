<?php
    include '../Server/koneksi.php';

    // Mengambil data dari form register.php milikmu
    $nama = $_POST['nama']; 
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Query disesuaikan dengan tabelmu (nama, email, password)
    $query = "INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$password_hash')";
    $result = mysqli_query($koneksi, $query);

    if ($result){
        echo "<script>alert('Register Berhasil! Silakan Login.'); window.location='../login.php';</script>";
    } else {
        echo "<script>alert('Register Gagal: " . mysqli_error($koneksi) . "'); window.location='../register.php';</script>";
    }
?>