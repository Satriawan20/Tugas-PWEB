<?php

$conn = mysqli_connect("localhost", "root", "", "absensi");

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Untuk menambahkan absensi
if (isset($_POST["submit"])) {
    // Ambil data dari form dan bersihkan
    $Nama = mysqli_real_escape_string($conn, $_POST["Nama"]);
    $Kepentingan = mysqli_real_escape_string($conn, $_POST["Kepentingan"]);
    $No_Telp = mysqli_real_escape_string($conn, $_POST["No_Telp"]);
    $Tanggal = mysqli_real_escape_string($conn, $_POST["TGL_Pencatatan"]);

    // untuk menambahkan data
    $addtotable = mysqli_query($conn, 
        "INSERT INTO kehadiran (Nama, Kepentingan, No_Telp, TGL_Pencatatan) 
         VALUES ('$Nama', '$Kepentingan', '$No_Telp', '$Tanggal')"
    );

    // Cek apakah query berhasil
    if ($addtotable) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($conn);
    }
}
?>