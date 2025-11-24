<?php
// File: views/user/kehadiran/proseskehadiran.php

// PENTING: Koneksi ke file wajib (asumsi berada 3 level di atas)
require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

switch ($aksi) {

    // ======================= TAMBAH =======================
    case 'tambah':
        // 1. Sanitasi dan validasi input
        $idsiswa = intval($_POST['idsiswa']);
        // Menggunakan real_escape_string untuk mencegah SQL Injection
        $tanggal = $koneksi->real_escape_string($_POST['tanggal']);
        $id_status = intval($_POST['id_status']);
        
        // Mengambil ID User dari dropdown baru (iduser_manual) yang ada di daftarkehadiran.php
        $iduser = intval($_POST['iduser_manual']);
        
        // Logika Foreign Key: Jika ID User tidak valid/kosong (0), set sebagai NULL
        if ($iduser === 0) {
            $iduser = 'NULL'; 
        }

        $sql = "
            INSERT INTO kehadiran (idsiswa, tanggal, id_status, iduser)
            VALUES ($idsiswa, '$tanggal', $id_status, $iduser) 
        ";

        if (mysqli_query($koneksi, $sql)) {
            echo "<script>
                    alert('Kehadiran berhasil ditambahkan!');
                    // PERBAIKAN: Redirect ke 3 level di atas (root)
                    window.location='../../../dashboard.php?hal=kehadiran/daftarkehadiran';
                  </script>";
        } else {
            // Tampilkan pesan error spesifik jika terjadi kegagalan (terutama foreign key)
            echo "<script>
                    alert('Gagal menambahkan kehadiran. Error Database: " . mysqli_error($koneksi) . "');
                    window.location='../../../dashboard.php?hal=kehadiran/daftarkehadiran';
                  </script>";
        }
        break;


    // ======================= EDIT =======================
    case 'edit':
        // 1. Sanitasi dan validasi input
        $id = intval($_POST['idkehadiran']);
        $tanggal = $koneksi->real_escape_string($_POST['tanggal']);
        $id_status = intval($_POST['id_status']);

        $sql = "
            UPDATE kehadiran
            SET tanggal='$tanggal', id_status=$id_status 
            WHERE idkehadiran=$id
        ";
        
        if (mysqli_query($koneksi, $sql)) {
            echo "<script>
                    alert('Kehadiran berhasil diperbarui!');
                    // PERBAIKAN: Redirect ke 3 level di atas (root)
                    window.location='../../../dashboard.php?hal=kehadiran/daftarkehadiran';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal memperbarui kehadiran.');
                    window.location='../../../dashboard.php?hal=kehadiran/daftarkehadiran';
                  </script>";
        }
        break;


    // ======================= HAPUS =======================
    case 'hapus':
        $id = intval($_GET['id']);

        $sql_hapus = "DELETE FROM kehadiran WHERE idkehadiran=$id";
        
        if (mysqli_query($koneksi, $sql_hapus)) {
            echo "<script>
                    alert('Data kehadiran berhasil dihapus!');
                    // PERBAIKAN: Redirect ke 3 level di atas (root)
                    window.location='../../../dashboard.php?hal=kehadiran/daftarkehadiran';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menghapus data kehadiran.');
                    window.location='../../../dashboard.php?hal=kehadiran/daftarkehadiran';
                  </script>";
        }
        break;


    default:
        echo "<script>
                alert('Aksi tidak dikenal!');
                window.location='../../../dashboard.php?hal=kehadiran/daftarkehadiran';
              </script>";
        break;
}