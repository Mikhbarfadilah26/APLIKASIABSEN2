<?php
// includes/konfig.php
// Pastikan $site_name didefinisikan sebagai VARIABEL ($)

// Base URL 
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/aplikasiikhbar2/');
}

$base_url  = BASE_URL;
$site_name = "Absensi Siswa"; // <-- DEFINISIKAN SEBAGAI VARIABEL
$site_desc = "Aplikasi Manajemen Kehadiran Siswa Berbasis Web"; 
$versi     = "1.0.0";
$penulis   = "Pengembang Aplikasi Absensi"; 

// ... kode lainnya ...
?>