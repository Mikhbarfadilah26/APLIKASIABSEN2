<?php
// ===============================================
// File: views/user/kelas/proseskelas.php
// Deskripsi: Logic CRUD Kelas
// ===============================================

require_once dirname(__DIR__, 3) . "/includes/koneksi.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Lokasi folder upload foto relatif dari file ini
$folderUpload = dirname(__DIR__, 3) . "/uploads/kelas/"; 
// Redirect menggunakan path yang benar (naik 3 level)
$redirect_daftarkelas = "../../../dashboard.php?hal=kelas/daftarkelas";

// --- Fungsi upload foto ---
function uploadFotoKelas($file, $folderUpload) {
    // Memastikan file yang diupload valid
    if (!isset($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return "default.png";
    }

    $namaFile = time() . "_" . basename($file['name']);
    $tmp = $file['tmp_name'];
    $tujuan = $folderUpload . $namaFile;

    // Pastikan folder ada
    if (!file_exists($folderUpload)) {
        @mkdir($folderUpload, 0777, true);
    }

    if (move_uploaded_file($tmp, $tujuan)) {
        return $namaFile;
    }

    return "default.png";
}

// ---------- TAMBAH KELAS ----------
if (isset($_POST['aksi']) && $_POST['aksi'] === "tambah") {

    $namakelas = mysqli_real_escape_string($koneksi, $_POST['namakelas']);
    $foto = uploadFotoKelas($_FILES['fotokelas'], $folderUpload);

    $sql = "INSERT INTO kelas (namakelas, fotokelas) VALUES ('$namakelas', '$foto')";
    
    if (mysqli_query($koneksi, $sql)) {
        // PERBAIKAN REDIRECT
        header("Location: {$redirect_daftarkelas}&pesan=tambah-ok");
    } else {
        header("Location: {$redirect_daftarkelas}&pesan=tambah-error");
    }
    exit;
}


// ---------- HAPUS KELAS ----------
if (isset($_GET['aksi']) && $_GET['aksi'] === "hapus") {

    $id = intval($_GET['id']);

    // ambil foto
    $q = mysqli_query($koneksi, "SELECT fotokelas FROM kelas WHERE idkelas=$id");
    $d = mysqli_fetch_assoc($q);
    
    // Hapus foto jika ada dan bukan default.png
    if ($d && $d['fotokelas'] != "default.png" && file_exists($folderUpload . $d['fotokelas'])) {
        @unlink($folderUpload . $d['fotokelas']);
    }

    if (mysqli_query($koneksi, "DELETE FROM kelas WHERE idkelas=$id")) {
        // PERBAIKAN REDIRECT
        header("Location: {$redirect_daftarkelas}&pesan=hapus-ok");
    } else {
        header("Location: {$redirect_daftarkelas}&pesan=hapus-error");
    }
    exit;
}


// ---------- EDIT KELAS ----------
if (isset($_POST['aksi']) && $_POST['aksi'] === "edit") {

    $id = intval($_POST['idkelas']);
    $namakelas = mysqli_real_escape_string($koneksi, $_POST['namakelas']);

    // jika upload foto baru
    if ($_FILES['fotokelas']['error'] === UPLOAD_ERR_OK) {

        // hapus foto lama
        $lama = mysqli_query($koneksi, "SELECT fotokelas FROM kelas WHERE idkelas=$id");
        $l = mysqli_fetch_assoc($lama);

        if ($l && $l['fotokelas'] != "default.png" && file_exists($folderUpload . $l['fotokelas'])) {
            @unlink($folderUpload . $l['fotokelas']);
        }

        $fotoBaru = uploadFotoKelas($_FILES['fotokelas'], $folderUpload);
        $sql = "UPDATE kelas SET namakelas='$namakelas', fotokelas='$fotoBaru' WHERE idkelas=$id";

    } else {
        // tanpa ganti foto
        $sql = "UPDATE kelas SET namakelas='$namakelas' WHERE idkelas=$id";
    }

    if (mysqli_query($koneksi, $sql)) {
        // PERBAIKAN REDIRECT
        header("Location: {$redirect_daftarkelas}&pesan=edit-ok");
    } else {
        // Redirect ke halaman edit jika gagal
        header("Location: ../../../dashboard.php?hal=kelas/editkelas&id={$id}&pesan=edit-error");
    }
    exit;
}

?>