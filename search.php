<?php
include 'koneksi.php';

$keyword = trim($_GET['search'] ?? '');

if ($keyword == '') {
    header("Location: index.php");
    exit;
}

$keywordEscaped = mysqli_real_escape_string($conn, $keyword);

/* === CEK PRODUK === */
$cekProduk = mysqli_query($conn, "
    SELECT id_produk 
    FROM produk 
    WHERE nama_produk LIKE '%$keywordEscaped%'
       OR deskripsi LIKE '%$keywordEscaped%'
    LIMIT 1
");

/* === CEK CERITA === */
$cekCerita = mysqli_query($conn, "
    SELECT id_cerita 
    FROM cerita 
    WHERE judul LIKE '%$keywordEscaped%'
    LIMIT 1
");

/* === REDIRECT === */
if (mysqli_num_rows($cekProduk) > 0) {

    // ➜ ke halaman produk (filter otomatis)
    header("Location: produk.php?search=" . urlencode($keyword));
    exit;

} elseif (mysqli_num_rows($cekCerita) > 0) {

    // ➜ ke halaman cerita (filter otomatis)
    header("Location: cerita.php?search=" . urlencode($keyword));
    exit;

} else {

    // ➜ default ke produk
    header("Location: produk.php?search=" . urlencode($keyword));
    exit;
}

