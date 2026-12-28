<?php
include 'koneksi.php';

$search     = $_GET['search'] ?? '';

// QUERY PRODUK
$where = [];

if ($search) {
    $searchEscaped = mysqli_real_escape_string($conn, $search);
    $where[] = "(p.nama_produk LIKE '%$searchEscaped%' 
                 OR p.deskripsi LIKE '%$searchEscaped%')";
}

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

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $usaha['nama_usaha']; ?> - Kontak</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
    
    <!-- NAVBAR -->
    <header>
        <div class="logo">
            <img src="uploads/logo/<?= $usaha['logo']; ?>" alt="Logo">
            <h1><?= $usaha['nama_usaha']; ?></h1>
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
                <input type="text" name="search" id="search-box" placeholder="Cari...">
                <button type="submit" class="search-btn">
                    <i class="fa fa-search"></i>
                </button>
            </form>
        </div>
    </header>

    <!-- KONTAK SECTION -->
        <section id="kontak-page" class="kontak-page fade-in">

            <!-- Judul -->
            <div class="kontak-header fade-in-up">
                <h2 class="tentang-title fade-in-up">Kontak <span><?= $usaha['nama_usaha']; ?></span></h2>
                <p>Kami siap membantu Anda. Hubungi kami melalui kontak di bawah ini.</p>
            </div>

            <div class="kontak-wrapper">

                <!-- INFORMASI KONTAK -->
                <div class="kontak-info fade-in-left">
                    <h3>Informasi Kontak</h3>

                    <div class="info-box alamat-box">
                        <i class="fa-solid fa-location-dot"></i>

                        <div class="alamat-text">
                            <?= $usaha['maps_iframe']; ?>
                            <p class="alamat-desc"><?= $usaha['alamat']; ?></p>
                        </div>
                    </div>

                    <div class="info-box">
                        <i class="fa-solid fa-envelope"></i>
                        <p><?= $usaha['email']; ?></p>
                    </div>

                    <div class="info-box">
                        <i class="fa-brands fa-whatsapp"></i>
                        <p><?= $usaha['nomor_wa']; ?></p>
                    </div>

                    <a href="<?= $usaha['instagram']; ?>" target="_blank" class="info-box ig-link">
                        <i class="fa-brands fa-instagram"></i>
                        <p>LocaShine</p>
                    </a>
                </div>

                <!-- FORM PESAN -->
                <div class="kontak-form fade-in-right">
                    <h3>Kirim Pesan</h3>
                    <form id="waForm">
                        <input type="text" id="nama" placeholder="Nama Lengkap" required>
                        <textarea id="pesan" placeholder="Pesan Anda..." required></textarea>

                        <button type="submit" class="btn-kirim">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </section>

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
        <a href="https://wa.me/<?php echo $noWA; ?>?text=<?php echo $pesan; ?>" 
            class="wa-float" 
            target="_blank">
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

    <!-- animasi fade in halaman tentang -->
    <script>
        const elements = document.querySelectorAll(
            '.fade-in, .fade-in-up, .fade-in-left, .fade-in-right'
        );

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                }
            });
        }, { threshold: 0.2 });

        elements.forEach(el => observer.observe(el));
    </script>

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
