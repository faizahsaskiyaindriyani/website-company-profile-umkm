<?php
include "koneksi.php";

// Ambil info visitor
$ip = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$page = $_SERVER['REQUEST_URI'];

// Masukkan ke database
mysqli_query($conn, "
    INSERT INTO visitor_logs (ip_address, user_agent, visited_page)
    VALUES ('$ip', '$user_agent', '$page')
");
