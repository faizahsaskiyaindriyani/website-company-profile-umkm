<?php
include 'koneksi.php';

$kategoriId = isset($_GET['kategori']) ? $_GET['kategori'] : '';

// Query produk berdasarkan kategori
if($kategoriId != '') {
    $produkQuery = mysqli_query($conn, "SELECT p.*, k.nama_kategori 
                                        FROM produk p 
                                        JOIN kategori k ON p.id_kategori = k.id_kategori
                                        WHERE p.id_kategori = '$kategoriId'
                                        ORDER BY p.created_at DESC");
} else {
    $produkQuery = mysqli_query($conn, "SELECT p.*, k.nama_kategori 
                                        FROM produk p 
                                        JOIN kategori k ON p.id_kategori = k.id_kategori
                                        ORDER BY p.created_at DESC");
}

while($row = mysqli_fetch_assoc($produkQuery)) {
    $category = strtolower($row['nama_kategori']);
    echo '<a href="detail_produk.php?id_produk='.$row['id_produk'].'" class="produk-card" data-category="'.$category.'">
            <img src="uploads/produk/'.$row['gambar'].'" alt="'.$row['nama_produk'].'">
            <div class="produk-info">
                <h3>'.$row['nama_produk'].'</h3>
                <p>Rp '.number_format($row['harga'],0,',','.').'</p>
            </div>
          </a>';
}
?>
