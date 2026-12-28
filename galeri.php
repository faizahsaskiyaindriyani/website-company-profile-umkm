<?php
include 'koneksi.php';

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

// --- GALERI ---
$galeriQuery = mysqli_query($conn, "SELECT * FROM galeri ORDER BY created_at DESC");

// nomor WA
$noWA = $usaha['nomor_wa'] ?? '';
$waText = urlencode("Halo, Zayyan Art Jewelry\n\nNama:\nPesan:");
?>


<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Zayyan Art Jewelry - Produk</title>
<link rel="stylesheet" href="style.css">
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
                <li><a href="produk.php" class="active">PRODUK</a></li>
                <li><a href="cerita.php">CERITA</a></li>
                <li><a href="tentang.php">TENTANG</a></li>
                <li><a href="kontak.php">KONTAK</a></li>
            </ul>
        </nav>

        <!-- SEARCH -->
        <div class="search-container">
            <form method="GET" action="search.php" class="search-form">
                <input type="text" name="search" id="search-box" placeholder="Cari produk...">
                <button type="submit" class="search-btn">
                    <i class="fa fa-search"></i>
                </button>
            </form>
        </div>
    </header>


    <!-- TITLE -->
    <div class="produk-header">
        <h2>Galeri <span>Zayyan Art Jewelry</span></h2>
        <p>Kegiatan Zayyan Art Jewelry Di Setiap Event</p>
    </div>


    <div class="galeri-grid">
        <?php if(mysqli_num_rows($galeriQuery) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($galeriQuery)): ?>
                <div class="galeri-card">
                    <img src="uploads/galeri/<?= $row['gambar']; ?>">
                    <div class="galeri-info">
                        <p><?= date('d M Y', strtotime($row['created_at'])); ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; margin-top:20px;">Galeri belum tersedia.</p>
        <?php endif; ?>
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
                    <li><a href="tentang.php"></i> Profil Usaha</a></li>
                    <li><a href="produk.php"></i> Katalog Produk</a></li>
                    <li><a href="galeri.php"></i> Galeri</a></li>
                    <li><a href="kontak.php"></i> Kontak</a></li>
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
    
    <!-- ===================== SCRIPTS ===================== -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    <!-- SCRIPT FILTER -->
    <script>
        filterButtons.forEach(btn => {
            btn.addEventListener("click", () => {
                filterButtons.forEach(b => b.classList.remove("active"));
                btn.classList.add("active");
                
                const filter = btn.dataset.filter;
                
                products.forEach(product => {
                    if (filter === "all" || product.dataset.category === filter) {
                        product.style.display = "block";
                    } else {
                        product.style.display = "none";
                    }
                });
            });
        });
    </script>
    

    <!-- SCROLL -->
    <script>
        const scrollBtn = document.getElementById("scrollTopBtn");
        
        window.addEventListener("scroll", function () {
            if (window.scrollY > 300) {
                scrollBtn.style.display = "block";
            } else {
                scrollBtn.style.display = "none";
            }
        });

        scrollBtn.addEventListener("click", function () {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const cards = document.querySelectorAll(".galeri-card");

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.classList.add("show");
                        }, index * 150); // delay bertahap
                    }
                });
            },
            { threshold: 0.2 }
        );

        cards.forEach(card => observer.observe(card));
    });
    </script>

</body>
</html>
