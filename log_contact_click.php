<?php
include 'koneksi.php';

if(isset($_GET['platform'])){
    $platform = $_GET['platform']; // "whatsapp" atau "instagram"

    // Catat klik
    mysqli_query($conn, "INSERT INTO contact_click (platform, created_at) VALUES ('$platform', NOW())");

    // Redirect ke tujuan
    if($platform == "whatsapp"){
        $q = mysqli_query($conn, "SELECT nomor_wa FROM info_usaha LIMIT 1");
        $row = mysqli_fetch_assoc($q);
        $noWA = $row['nomor_wa'];
        $text = urlencode("Halo, Zayyan Art Jewelry\n\nNama:\nPesan:");
        header("Location: https://wa.me/$noWA?text=$text");
    } elseif($platform == "instagram"){
        $q = mysqli_query($conn, "SELECT instagram FROM info_usaha LIMIT 1");
        $row = mysqli_fetch_assoc($q);
        header("Location: ".$row['instagram']);
    }
    exit;
}
?>
