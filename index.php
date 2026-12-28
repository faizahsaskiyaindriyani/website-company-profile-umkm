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
        
        <!-- SEARCH BUTTON -->
         <div class="search-container">
            <i class="fa fa-search" id="search-icon"></i>
            <input type="text" id="search-box" placeholder="Cari produk...">
        </div>
    </header>


    <!-- HERO SECTION -->
    <section id="home" class="hero">
        <div class="hero-text">
            <h2>Aksesoris Handmade Unik & Estetik</h2>
            <p>Dibuat dengan detail penuh cinta oleh Zayyan Art Jewelry</p>
            <a href="produk.html" class="btn">Lihat Produk</a>
        </div>
    </section>

    <!-- TENTANG USAHA -->
    <section class="about-section">
    <h2 class="judul-tentang">ZAYYAN ART <span>JEWELRY</span></h2>
    <p class="about-subtitle">
        Temukan Keindahan Aksesoris Unik Di Sini
    </p>

    <!-- FOTO-FOTO KEGIATAN -->
    <div class="about-gallery">
        <img src="img/kegiatan1.jpg" alt="">
        <img src="img/kegiatan2.jpg" alt="">
        <img src="img/kegiatan3.jpg" alt="">
        <img src="img/kegiatan4.jpg" alt="">
        <img src="img/kegiatan5.jpg" alt="">
        <img src="img/kegiatan6.jpg" alt="">
        <img src="img/kegiatan5.jpg" alt="">
        <img src="img/kegiatan6.jpg" alt="">
    </div>

</section>


    <!-- KATEGORI PRODUK -->
    <section id="kategori" class="kategori-section">
        <h2 class="judul-kategori">KATEGORI <span>PRODUK</span></h2>
        
        <!-- Swiper -->
        <div class="swiper kategoriSwiper">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div class="swiper-slide">
                    <a class="product-card" href="detail-produk1.html">
                        <img src="images/gelang.jpg" alt="Gelang">
                        <div class="product-info">
                            <p class="product-title">Gelang</p>
                        </div>
                    </a>
                </div>
                
                <!-- Slide 2 -->
                <div class="swiper-slide">
                    <a class="product-card" href="detail-produk2.html">
                        <img src="images/kalung.jpg" alt="Kalung">
                        <div class="product-info">
                            <p class="product-title">Kalung</p>
                        </div>
                    </a>
                </div>
        
                <!-- Slide 3 -->
                <div class="swiper-slide">
                    <a class="product-card" href="detail-produk3.html">
                        <img src="images/anting.jpg" alt="Anting">
                        <div class="product-info">
                            <p class="product-title">Anting</p>
                        </div>
                    </a>
                </div>
        
                <!-- Slide 4 -->
                <div class="swiper-slide">
                    <a class="product-card" href="detail-produk4.html">
                        <img src="images/cincin.jpg" alt="Cincin">
                        <div class="product-info">
                            <p class="product-title">Cincin</p>
                        </div>
                    </a>
                </div>
        
                <!-- Slide 5 -->
                <div class="swiper-slide">
                    <a class="product-card" href="detail-produk5.html">
                        <img src="images/bros.jpg" alt="Bros">
                        <div class="product-info">
                            <p class="product-title">Bros</p>
                        </div>
                    </a>
                </div>
            </div>
            
            <!-- Tombol navigasi kategori -->
            <div class="slider-prev"></div>
            <div class="slider-next"></div>
            
            <!-- Pagination -->
            <div class="swiper-pagination"></div>
        </div>
    </section>


    <!-- CERITA -->
    <section id="certita" class="cerita-section">
        <h2 class="judul-cerita">CER<span>ITA</span></h2>
        
        <div class="cerita-container">
            <!-- Story 1 -->
            <div class="story-card">
                <img src="img/story1.jpg" alt="">
                <h3 class="story-title">LOZY RAMADHAN COLLECTION 2026</h3>
            </div>

            <!-- Story 2 -->
            <div class="story-card">
                <img src="img/story2.jpg" alt="">
                <h3 class="story-title">MODEST PADEL LOOK: RINGAN, RAPI, READY TO PLAY</h3>
            </div>

            <!-- Story 3 -->
            <div class="story-card">
                <img src="img/story3.jpg" alt="">
                <h3 class="story-title">ESSENTIAL ACTIVEWEAR: DESIGNED TO MOVE WITH YOU</h3>
            </div>
        </div>

        <!-- TOMBOL LIHAT SEMUA -->
        <div class="stories-button-wrapper">
            <a href="cerita.html" class="stories-button">Lihat Semua Cerita</a>
        </div>
    </section>

    <!-- TESTIMONI -->
    <section id="testimoni" class="testimoni">
        <h2 class="judul-testimoni"> TESTIMONI <span>PELANGGAN</span></h2>
        <p> 98% Pelanggan Puas Dengan Hasil Karya Zayyan Art Jewelry </p>
            <!-- Swiper -->
            <div class="swiper testiSwiper">
                <div class="swiper-wrapper">
                    
                    <div class="swiper-slide">
                        <img src="images/testi1.png" class="testi-img">
                    </div>

                    <div class="swiper-slide">
                        <img src="images/testi1.png" class="testi-img">
                    </div>

                    <div class="swiper-slide">
                        <img src="images/testi1.png" class="testi-img">
                    </div>
                </div>
                
                <!-- BUTTON -->
                <div class="testi-prev"><i class="fa-solid fa-chevron-left"></i></div>
                <div class="testi-next"><i class="fa-solid fa-chevron-right"></i></div>
                <!-- PAGINATION -->
                <div class="swiper-pagination"></div>
            </div>
        </section>

        

        <!-- KONTAK -->
        <section id="kontak" class="kontak">
        <h2 class="judul-kontak"> KONTAK <span>ZAYYAN ART JEWELRY</span></h2>
            
            <div class="kontak-card">
                <p>Tertarik? Ingin memesan? </p>
                <p>Hubungi kami melalui Kontak Yang Tertera Dibawah Ini:</p>
                <!-- WA -->
                <a href="https://wa.me/6282337216526" onclick="recordContactClick('whatsapp')">
                    <img src="images/wa_logo.webp" alt="WhatsApp" class="contact-img">
                </a>

                <!-- IG -->
                <a href="https://ig.me.zayyanartjewelry/" target="_blank" class="contact-img btn">
                    <img src="images/ig_logo.png" alt="Instagram" class="contact-img">
                </a>
            </div>
        </section>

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
    
    <!-- SEARCh -->
    <script>
        document.getElementById("search-icon").addEventListener("click", function () {
            const searchBox = document.getElementById("search-box");
            searchBox.classList.toggle("active");
            searchBox.focus();
            });
    </script>

    <script>
        /* ===== SLIDER KATEGORI ===== */
        var kategoriSwiper = new Swiper(".kategoriSwiper", {
            slidesPerView: 4,
            spaceBetween: 20,
            loop: true,
            navigation: {
                nextEl: ".slider-next",
                prevEl: ".slider-prev",
            },
            pagination: {
                el: ".kategoriSwiper .swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                320: { slidesPerView: 1 },
                640: { slidesPerView: 2 },
                768: { slidesPerView: 3 },
                1024: { slidesPerView: 4 }
            }
        });
        
        /* ===== SLIDER TESTIMONI ===== */
        var testiSwiper = new Swiper(".testiSwiper", {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            navigation: {
                nextEl: ".testi-next",
                prevEl: ".testi-prev",
            },
            pagination: {
                el: ".testiSwiper .swiper-pagination",
                clickable: true,
            },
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
