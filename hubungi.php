<?php
include "koneksi.php";

// Ambil info usaha
$usahaQuery = mysqli_query($conn, "SELECT nama_usaha, nomor_wa, instagram FROM info_usaha LIMIT 1");
$usaha = mysqli_fetch_assoc($usahaQuery);

// Nomor WA & IG dari DB
$noWA = $usaha['nomor_wa'] ?? '';
$instagram = $usaha['instagram'] ?? '';

// Jika tombol WA/IG diklik (opsional via GET untuk log)
if(isset($_GET['platform'])){
    $platform = $_GET['platform'];

    // Catat klik ke database
    mysqli_query($conn, "
        INSERT INTO contact_click (platform, created_at) 
        VALUES ('$platform', NOW())
    ");

    // Redirect
    if($platform == "whatsapp"){
        $pesan = urlencode("Halo, Zayyan Art Jewelry\n\nNama:\nPesan:");
        header("Location: https://wa.me/$noWA?text=$pesan");
    } else if($platform == "instagram"){
        header("Location: $instagram");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - <?= $usaha['nama_usaha']; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .contact-buttons { display:flex; gap:20px; margin-top:30px; }
        .contact-btn { display:flex; flex-direction:column; align-items:center; text-decoration:none; color:#000; }
        .contact-btn img { width:80px; height:80px; }
        .contact-btn p { margin-top:5px; font-weight:bold; }
    </style>
</head>
<body>

<h1>Hubungi Kami</h1>
<p>Silakan pilih platform untuk menghubungi kami:</p>

<div class="contact-buttons">
    <!-- WhatsApp -->
    <a href="?platform=whatsapp" class="contact-btn">
        <img src="images/wa_logo.webp" alt="WhatsApp">
        <p>WhatsApp</p>
    </a>

    <!-- Instagram -->
    <a href="?platform=instagram" class="contact-btn" target="_blank">
        <img src="images/ig_logo.png" alt="Instagram">
        <p>Instagram</p>
    </a>
</div>

</body>
</html>
