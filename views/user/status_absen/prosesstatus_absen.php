<?php
// ===============================================
// File : prosesstatus_absen.php
// Deskripsi : Logika Pemrosesan CRUD Status Absen
// ===============================================

require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

$aksi = $_REQUEST['aksi'] ?? '';
$redirect_url = "../../../dashboard.php?hal=status_absen/daftarstatus_absen"; // PATH UTAMA

// ===================== TAMBAH =====================
if ($aksi === 'tambah') {
    // 1. Ambil data
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_status']); // Sanitasi Input

    // 2. Query INSERT
    // CATATAN: PENGGUNAAN PREPARED STATEMENTS SANGAT DISARANKAN
    $sql = "INSERT INTO status_absen (nama_status) VALUES ('$nama')";
    
    if (mysqli_query($koneksi, $sql)) {
        // Jika sukses, redirect dengan pesan sukses
        header("Location: " . $redirect_url . "&status=sukses_tambah");
    } else {
        // Jika gagal, redirect dengan pesan gagal
        header("Location: " . $redirect_url . "&status=gagal");
    }
    exit;
}

// ===================== EDIT =====================
if ($aksi === 'edit') {
    // 1. Ambil data
    $id = mysqli_real_escape_string($koneksi, $_POST['id_status']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_status']); // Sanitasi Input

    // 2. Query UPDATE
    $sql = "UPDATE status_absen SET nama_status='$nama' WHERE id_status='$id'";
    
    if (mysqli_query($koneksi, $sql)) {
        // Jika sukses, redirect dengan pesan sukses
        header("Location: " . $redirect_url . "&status=sukses_edit");
    } else {
        // Jika gagal, redirect dengan pesan gagal
        header("Location: " . $redirect_url . "&status=gagal");
    }
    exit;
}

// ===================== HAPUS =====================
if ($aksi === 'hapus') {
    // 1. Ambil data ID dari GET
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    // 2. Query DELETE
    $sql = "DELETE FROM status_absen WHERE id_status='$id'";
    
    if (mysqli_query($koneksi, $sql)) {
        // Jika sukses, redirect dengan pesan sukses
        header("Location: " . $redirect_url . "&status=sukses_hapus");
    } else {
        // Jika gagal, redirect dengan pesan gagal
        header("Location: " . $redirect_url . "&status=gagal");
    }
    exit;
}
?>