<?php
// Konfigurasi kredensial database
$host     = "localhost";
$user     = "root";        // username MySQL kamu
$password = "";            // password MySQL (biasanya kosong jika pakai XAMPP)
$database = "zayyan";   // nama database kamu

// Koneksi ke database
$conn = mysqli_connect($host, $user, $password, $database);

// Cek status koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
