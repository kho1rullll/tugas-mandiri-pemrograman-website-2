<?php
    session_start();
    include '../Server/koneksi.php';

    // Desainmu menggunakan Email untuk login (bukan username)
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // Verifikasi password yang sudah di-hash
        if (password_verify($password, $user['password'])) {
            // Simpan nama ke session untuk ditampilkan di dashboard
            $_SESSION['nama'] = $user['nama']; 
            
            header("Location: ../dashboard.php");
            exit();
        } else {
            echo "<script>alert('Password salah!'); window.location='../login.php';</script>";
        }
    } else {
        echo "<script>alert('Email tidak ditemukan!'); window.location='../login.php';</script>";
    }
?>