<?php
include 'koneksi.php';
$search = $_GET['search'] ?? '';

// --- QUERY CERITA ---
$whereCerita = [];
if ($search) {
    $searchEscaped = mysqli_real_escape_string($conn, $search);
    $whereCerita[] = "(judul LIKE '%$searchEscaped%' OR deskripsi_cerita LIKE '%$searchEscaped%')";
}

$whereSQL = count($whereCerita) ? "WHERE " . implode(" AND ", $whereCerita) : "";

$query = mysqli_query($conn, "SELECT * FROM cerita $whereSQL ORDER BY created_at DESC");

if (!$query) {
    die("Query cerita gagal: " . mysqli_error($conn));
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
<title>Zayyan Art Jewelry - Cerita</title>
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

<!-- TITLE -->
<div class="produk-header">
    <h2>Cerita <span>Zayyan</span></h2>
    <p>Berbagi kisah di balik setiap produk handmade kami</p>
</div>

    <!-- CERITA -->

    
        <?php if ($search): ?>
            <div class="search-result-box"></div>
            <p style="margin-top:10px;color:#555;font-style:italic;">
                Menampilkan hasil pencarian untuk "<strong><?= htmlspecialchars($search) ?></strong>"
            </p>
        <?php endif; ?>
    </div>

    <section class="cerita-section">

        <div class="cerita-list-horizontal">
            <?php while ($c = mysqli_fetch_assoc($query)) { ?>
                <a href="detail_cerita.php?id_cerita=<?php echo $c['id_cerita']; ?>" class="cerita-card-horizontal">

                    <!-- TEXT -->
                    <div class="cerita-text">
                        <h3><?php echo $c['judul']; ?></h3>

                        <div class="cerita-meta">
                            <?php echo date('d F Y', strtotime($c['created_at'])); ?>
                        </div>

                        <p>
                            <?php echo substr(strip_tags($c['deskripsi_cerita']), 0, 150); ?>...
                        </p>
                    </div>

                    <!-- IMAGE -->
                    <div class="cerita-img">
                        <?php if ($c['gambar']) { ?>
                            <img src="uploads/cerita/<?php echo $c['gambar']; ?>">
                        <?php } else { ?>
                            <img src="images/default-cerita.jpg">
                        <?php } ?>
                    </div>

                </a>
            <?php } ?>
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





<script>
function toggleReadMore(btn) {
    var parent = btn.parentElement;
    var dots = parent.querySelector(".dots");
    var moreText = parent.querySelector(".more");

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
