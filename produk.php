<?php
include 'koneksi.php';
$produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY created_at DESC");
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
                <li><a href="index.html">HOME</a></li>
                <li><a href="produk.php">PRODUK</a></li>
                <li><a href="cerita.html">CERITA</a></li>
                <li><a href="tentang.html">TENTANG</a></li>
                <li><a href="kontak.html">KONTAK</a></li>
            </ul>
        </nav>
        
        <!-- SEARCH BUTTON -->
         <div class="search-container">
            <i class="fa fa-search" id="search-icon"></i>
            <input type="text" id="search-box" placeholder="Cari produk...">
        </div>
    </header>
    
    <!-- TITLE -->
    <div class="produk-header">
        <h2>Daftar <span>Produk</span></h2>
        <p>Temukan koleksi aksesoris handmade terbaik dari Zayyan Art Jewelry</p>
    </div>

    <!-- FILTER PRODUK -->
    <div class="produk-filter">
        <button class="filter-btn active" data-filter="all">Semua</button>
        <button class="filter-btn" data-filter="gelang">Gelang</button>
        <button class="filter-btn" data-filter="kalung">Kalung</button>
        <button class="filter-btn" data-filter="anting">Anting</button>
        <button class="filter-btn" data-filter="cincin">Cincin</button>
        <button class="filter-btn" data-filter="bros">Bros</button>
    </div>

    <div class="produk-grid">
        <?php while($row = mysqli_fetch_assoc($produk)) { ?>

            <div class="produk-card" data-category="<?php echo strtolower($row['id_kategori']); ?>">
                <a href="produk.php?id_produk=<?php echo $row['id_produk']; ?>"></a>

                <img src="uploads/produk/<?php echo $row['gambar']; ?>" alt="<?php echo $row['nama_produk']; ?>">

                <div class="produk-info">
                    <h3><?php echo $row['nama_produk']; ?></h3>
                    <p>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
                </div>
            </div>

        <?php } ?>

        </div>


    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-container">
            
            <!-- Kolom 1 -->
            <div class="footer-col">
                <h2 class="footer-logo">Zayyan <span>Art Jewelry</span></h2>
                <p class="footer-desc">
                    Zayyan Art Jewelry adalah usaha kerajinan tangan (aksesoris) rumahan 
                    yang menghadirkan produk handmade unik, berkualitas, dan elegan.
                </p>
            </div>
            
            <!-- Kolom 2 -->
            <div class="footer-col">
                <h3 class="footer-title">About Us</h3>
                <ul>
                    <li><a href="#profil"><i class="fa-solid fa-chevron-right"></i> Profil Usaha</a></li>
                    <li><a href="#profil"><i class="fa-solid fa-chevron-right"></i> Sejarah</a></li>
                    <li><a href="#profil"><i class="fa-solid fa-chevron-right"></i> Katalog Produk</a></li>
                    <li><a href="#profil"><i class="fa-solid fa-chevron-right"></i> Testimoni</a></li>
                    <li><a href="#profil"><i class="fa-solid fa-chevron-right"></i> Kontak</a></li>
                </ul>
            </div>
            
            <!-- Kolom 3 -->
            <div class="footer-col">
                <h3 class="footer-title">Contact Us</h3>
                
            <!-- Map -->
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18..."
                width="100%" height="120" style="border:0;" loading="lazy"></iframe>
                
                <ul class="contact-list">
                    <li><i class="fa-solid fa-location-dot"></i> Jember, Jawa Timur</li>
                    <li><i class="fa-solid fa-envelope"></i> zayyanartjewelry@gmail.com</li>
                    <li><i class="fa-brands fa-whatsapp"></i> 0812-3456-7890</li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            Copyright © 2025. All rights reserved. Powered by Zayyan Art Jewelry.
        </div>
        
        <!-- Tombol Scroll to Top -->
        <button id="scrollTopBtn"><i class="fa-solid fa-arrow-up"></i></button>
        
        <!-- Tombol WhatsApp Mengambang -->
        <a href="https://wa.me/6281234567890" class="wa-float" target="_blank">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
    </footer>
    
    <!-- ===================== SCRIPTS ===================== -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    <!-- SCRIPT FILTER -->
    <script>
        const filterButtons = document.querySelectorAll(".filter-btn");
        const products = document.querySelectorAll(".produk-card");
        
        filterButtons.forEach(btn => {
            btn.addEventListener("click", () => {
                // aktifkan tombol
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
    
    <!-- SEARCH -->
    <script>
        document.getElementById("search-icon").addEventListener("click", function () {
            const searchBox = document.getElementById("search-box");
            searchBox.classList.toggle("active");
            searchBox.focus();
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
</body>
</html>
