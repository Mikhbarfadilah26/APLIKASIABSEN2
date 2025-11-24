<?php
// ====================================================
// File : prosesdetilkehadiran.php
// ====================================================

require_once dirname(__DIR__, 3) . '/includes/koneksi.php';
require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/fungsiupload.php'; // fungsi upload_file

// Aksi yang diterima
$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

// Redirect dasar
$redirect = "../../../dashboard.php?hal=detilkehadiran/daftardetilkehadiran";

// Folder upload
$folderUpload = dirname(__DIR__, 3) . "/uploads/absen/";
if (!is_dir($folderUpload)) {
    mkdir($folderUpload, 0777, true);
}

// ====================================================
// TAMBAH DATA
// ====================================================
if ($aksi == "tambah") {

    $idabsen      = intval($_POST['idabsen']);
    $idkehadiran  = intval($_POST['idkehadiran']);
    $waktuabsen   = mysqli_real_escape_string($koneksi, $_POST['waktuabsen']);
    $device       = mysqli_real_escape_string($koneksi, $_POST['device'] ?? "");
    $fotoFinal    = "default.png";

    // Upload foto bila ada
    if (!empty($_FILES['foto']['name'])) {
        $up = upload_file($_FILES['foto'], $folderUpload);
        if ($up['success']) {
            $fotoFinal = basename($up['path']);
        }
    }

    $sql = "
        INSERT INTO detilkehadiran (idabsen, idkehadiran, waktuabsen, device, fotopath)
        VALUES ('$idabsen', '$idkehadiran', '$waktuabsen', '$device', '$fotoFinal')
    ";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: $redirect&pesan=Data berhasil ditambahkan");
    } else {
        header("Location: $redirect&pesan=Gagal menambahkan data. Error: " . mysqli_error($koneksi));
    }
    exit;
}

// ====================================================
// EDIT DATA
// ====================================================
if ($aksi == "edit") {

    $id = intval($_POST['iddetilkehadiran']);
    if ($id <= 0) {
        header("Location: $redirect&pesan=ID tidak valid untuk edit");
        exit;
    }

    // Ambil data lama
    $q = $koneksi->query("SELECT * FROM detilkehadiran WHERE iddetilkehadiran = $id");
    $data_lama = $q->fetch_assoc();

    if (!$data_lama) {
        header("Location: $redirect&pesan=Data lama tidak ditemukan");
        exit;
    }

    $idkehadiran = intval($_POST['idkehadiran']);
    $waktuabsen  = mysqli_real_escape_string($koneksi, $_POST['waktuabsen']);
    $device      = mysqli_real_escape_string($koneksi, $_POST['device'] ?? "");
    $fotoFinal   = $data_lama['fotopath'];

    // Upload foto baru bila ada
    if (!empty($_FILES['foto']['name'])) {
        $up = upload_file($_FILES['foto'], $folderUpload);
        if ($up['success']) {

            // Hapus foto lama jika bukan default
            if ($data_lama['fotopath'] != 'default.png' &&
                file_exists($folderUpload . $data_lama['fotopath'])
            ) {
                @unlink($folderUpload . $data_lama['fotopath']);
            }

            $fotoFinal = basename($up['path']);
        }
    }

    // Update data
    $sql = "
        UPDATE detilkehadiran SET
            idkehadiran = '$idkehadiran',
            waktuabsen  = '$waktuabsen',
            device      = '$device',
            fotopath    = '$fotoFinal'
        WHERE iddetilkehadiran = $id
    ";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: $redirect&pesan=Data berhasil diubah");
    } else {
        header("Location: $redirect&pesan=Gagal mengubah data. Error: " . mysqli_error($koneksi));
    }
    exit;
}

// ====================================================
// HAPUS DATA
// ====================================================
if ($aksi == "hapus") {

    $id = intval($_GET['id']);
    if ($id <= 0) {
        header("Location: $redirect&pesan=ID tidak valid untuk hapus");
        exit;
    }

    // Ambil foto lama
    $q = $koneksi->query("SELECT fotopath FROM detilkehadiran WHERE iddetilkehadiran = $id");
    $d = $q->fetch_assoc();

    // Hapus file foto bila ada
    if ($d && $d['fotopath'] != 'default.png' &&
        file_exists($folderUpload . $d['fotopath'])
    ) {
        @unlink($folderUpload . $d['fotopath']);
    }

    // Hapus data
    if (mysqli_query($koneksi, "DELETE FROM detilkehadiran WHERE iddetilkehadiran = $id")) {
        header("Location: $redirect&pesan=Data berhasil dihapus");
    } else {
        header("Location: $redirect&pesan=Gagal menghapus data. Error: " . mysqli_error($koneksi));
    }
    exit;
}

// ====================================================
// AKSI TIDAK DIKENALI
// ====================================================
header("Location: $redirect&pesan=Aksi tidak dikenali");
exit;
