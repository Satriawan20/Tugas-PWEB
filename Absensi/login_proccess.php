<?php
session_start();

// Koneksi database
$conn = mysqli_connect("localhost", "root", "", "absensi");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil data dari form
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

// Ganti 'login' dengan nama tabel kamu (jika kamu simpan data di tabel 'login')
$query = "SELECT * FROM login WHERE username='$username' AND password='$password'"; 
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 1) {
    // Login berhasil
    $_SESSION['user'] = 'admin';
    header("Location: admin.php");
    exit;
} else {
    // Login gagal
    echo "<script>alert('Username atau password salah!'); window.location='login.php';</script>";
}
?>