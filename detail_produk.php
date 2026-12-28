<?php
include 'koneksi.php';

// Ambil ID produk dari URL
if (!isset($_GET['id_produk'])) {
    echo "<script>alert('Produk tidak ditemukan'); window.location='produk.php';</script>";
    exit;
}

$id_produk = $_GET['id_produk'];

// Ambil data produk
$query = mysqli_query($conn, "SELECT p.*, k.nama_kategori 
                               FROM produk p 
                               JOIN kategori k ON p.id_kategori = k.id_kategori
                               WHERE p.id_produk='$id_produk'");
$data = mysqli_fetch_assoc($query);

// --- INFO USAHA ---
$usahaQuery = mysqli_query($conn, "SELECT 
        nama_usaha,
        deskripsi_usaha,
        tentang_kami,
        visi_misi,
        keunggulan,
        alamat,
        nomor_wa,
        email,
        instagram,
        maps_iframe,
        logo
    FROM info_usaha 
    LIMIT 1");
$usaha = mysqli_fetch_assoc($usahaQuery);

// nomor WA
$noWA = $usaha['nomor_wa'] ?? '';

// pesan default
$waText = urlencode("Halo, Zayyan Art Jewelry\n\nNama:\nPesan:");

if (!$data) {
    echo "<script>alert('Produk tidak ditemukan'); window.location='produk.php';</script>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zayyan Art Jewelry - Handmade Accessories</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
    
    <!-- NAVBAR -->
    <header>
        <div class="logo">
            <img src="images/logo.png" alt="Zayyan Logo">
            <h1>Zayyan Art Jewelry</h1>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">HOME</a></li>
                <li><a href="produk.php">PRODUK</a></li>
                <li><a href="cerita.php">CERITA</a></li>
                <li><a href="tentang.php">TENTANG</a></li>
                <li><a href="kontak.php">KONTAK</a></li>
            </ul>
        </nav>
        
        <!-- SEARCH -->
        <div class="search-container">
            <form method="GET" action="search.php" class="search-form">
                <input type="text" name="search" id="search-box" placeholder="Cari Cerita...">
                <button type="submit" class="search-btn">
                    <i class="fa fa-search"></i>
                </button>
            </form>
        </div>
    </header>


    <!-- DETAIL PRODUK -->
    <div class="detail-container">
        <div class="detail-image">
            <img src="uploads/produk/<?php echo $data['gambar']; ?>" alt="<?php echo $data['nama_produk']; ?>">
        </div>

        <div class="detail-info">
            <h2><?php echo $data['nama_produk']; ?></h2>
            <p class="price">Rp <?php echo number_format($data['harga'],0,',','.'); ?></p>
            <?php if(!empty($data['bahan'])) { ?>
                <p><strong>Bahan:</strong> <?php echo $data['bahan']; ?></p>
            <?php } ?>
            <?php if(!empty($data['deskripsi'])) { ?>
                <p><strong>Deskripsi:</strong> <?php echo nl2br($data['deskripsi']); ?></p>
            <?php } ?>
            <!-- Tombol WhatsApp -->
            <a href="<?php echo $waLink; ?>" class="order-btn" target="_blank">
                <i class="fa-brands fa-whatsapp"></i> Hubungi
            </a>


        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-container">
            
            <!-- Kolom 1 -->
            <div class="footer-col">
                <h2 class="footer-logo"><?= $usaha['nama_usaha']; ?></h2>
                <p class="footer-desc"><?= $usaha['deskripsi_usaha']; ?></p>
            </div>
            
            <!-- Kolom 2 -->
            <div class="footer-col">
                <h3 class="footer-title">About Us</h3>
                <ul>
                    <li><a href="tentang.php"><i class="fa-solid fa-chevron-right"></i> Profil Usaha</a></li>
                    <li><a href="produk.php"><i class="fa-solid fa-chevron-right"></i> Katalog Produk</a></li>
                    <li><a href="kontak.php"><i class="fa-solid fa-chevron-right"></i> Kontak</a></li>
                </ul>
            </div>
            
            <!-- Kolom 3 -->
            <div class="footer-col">
                <h3 class="footer-title">Contact Us</h3>
                <?= $usaha['maps_iframe']; ?>
                <ul class="contact-list">
                    <li><i class="fa-solid fa-location-dot"></i> <?= $usaha['alamat']; ?></li>
                    <li><i class="fa-solid fa-envelope"></i> <?= $usaha['email']; ?></li>
                    <li><i class="fa-brands fa-whatsapp"></i> <?= $usaha['nomor_wa']; ?></li>
                </ul>
            </div>

        </div>
        
        <div class="footer-bottom">
            Copyright © <?= date('Y'); ?> <?= $usaha['nama_usaha']; ?>
        </div>
        
        <!-- Tombol Scroll to Top -->
        <button id="scrollTopBtn"><i class="fa-solid fa-arrow-up"></i></button>
        
        <!-- Tombol WhatsApp Mengambang -->
        <a href="https://wa.me/<?php echo $noWA; ?>?text=<?php echo $waText; ?>"
        class="wa-float"
        target="_blank">
            <i class="fa-brands fa-whatsapp"></i>
        </a>

    </footer>

    <!-- WA Mengambang -->
    <script>
        document.getElementById("waForm").addEventListener("submit", function (e) {
            e.preventDefault();

            let nama  = document.getElementById("nama").value;
            let pesan = document.getElementById("pesan").value;

            let tujuan = "6282337216526"; // ganti kalau dari database nanti

            let text = `Halo, Zayyan Art Jewelry%0A%0A` +
                    `Nama: ${nama}%0A` +
                    `Pesan: ${pesan}`;

            window.open(`https://wa.me/${tujuan}?text=${text}`, "_blank");
        });
    </script>

</body>
</html>
