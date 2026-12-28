<?php
include 'koneksi.php';

if (!isset($_GET['id_cerita'])) {
    echo "<script>alert('Cerita tidak ditemukan'); window.location='cerita.php';</script>";
    exit;
}

$id_cerita = $_GET['id_cerita'];
$query = mysqli_query($conn, "SELECT * FROM cerita WHERE id_cerita='$id_cerita'");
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
    echo "<script>alert('Cerita tidak ditemukan'); window.location='cerita.php';</script>";
    exit;
}

// Ambil 3 cerita terbaru lain untuk sidebar
$related = mysqli_query($conn, "SELECT * FROM cerita WHERE id_cerita != '$id_cerita' ORDER BY created_at DESC LIMIT 3");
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

        <div class="artikel-container">

            <!-- ARTIKEL -->
            <article class="artikel-content">

                <h1 class="artikel-judul"><?php echo $data['judul']; ?></h1>
                
                <div class="artikel-meta">
                    <i class="fa-reguler fa-calendar"></i>
                    <?php echo date("d F Y", strtotime($data['created_at'])); ?>
                </div>

                <?php if($data['gambar']) { ?>
                    <div class="artikel-cover">
                        <img src="uploads/cerita/<?php echo $data['gambar']; ?>" alt="<?php echo $data['judul']; ?>">
                    </div>
                <?php } ?>

                <div class="artikel-isi">
                    <?php echo nl2br($data['deskripsi_cerita']); ?>
                </div>
                
                 <a href="cerita.php" class="artikel-back">← Kembali ke daftar cerita</a>
                
            </article>

            <!-- SIDEBAR -->
            <aside class="artikel-sidebar">
                <h3>Cerita Lainnya</h3>
                <ul>
                    <?php while($row = mysqli_fetch_assoc($related)) { ?>
                        <li>
                            <a href="detail_cerita.php?id_cerita=<?php echo $row['id_cerita']; ?>">
                                <?php echo $row['judul']; ?>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </aside>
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

<script>
function toggleReadMore() {
    var dots = document.getElementById("dots");
    var moreText = document.getElementById("more");
    var btn = event.target;

    if(dots.style.display === "none") {
        dots.style.display = "inline";
        btn.textContent = "Baca Selengkapnya";
        moreText.style.display = "none";
    } else {
        dots.style.display = "none";
        btn.textContent = "Baca Lebih Sedikit";
        moreText.style.display = "inline";
    }
}
</script>

</body>
</html>
