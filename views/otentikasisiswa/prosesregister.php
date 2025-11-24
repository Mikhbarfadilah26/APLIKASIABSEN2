<?php
// ===============================================
// File: views/otentikasisiswa/prosesregister_siswa.php
// Deskripsi: Logika pemrosesan pendaftaran siswa baru
// ===============================================

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php?hal=register_siswa");
    exit;
}

// Include koneksi dan fungsi helper
require_once 'includes/koneksi.php';
require_once 'includes/fungsivalidasi.php';
require_once 'includes/fungsiupload.php';

// Ambil data dan sanitize
$idkelas = sanitize_input($_POST['idkelas']);
$NIS = sanitize_input($_POST['NIS']);
$namasiswa = sanitize_input($_POST['namasiswa']);
$username = sanitize_input($_POST['username']);
$password = $_POST['password'];

$error = "";

// Validasi dasar
if (!$idkelas || !$NIS || !$namasiswa || !$username || !$password) {
    $error = "Semua field wajib diisi.";
}

// Cek username siswa tidak boleh duplikat
if (!$error) {
    $cek = $koneksi->prepare("SELECT username FROM siswa WHERE username=?");
    $cek->bind_param("s", $username);
    $cek->execute();
    $cek->store_result();
    if ($cek->num_rows > 0) {
        $error = "Username sudah digunakan.";
    }
    $cek->close();
}

// Upload foto siswa (opsional)
$fotosiswa_path = NULL;
if (!$error && isset($_FILES['fotosiswa']) && $_FILES['fotosiswa']['error'] == UPLOAD_ERR_OK) {
    $upload = upload_file($_FILES['fotosiswa'], 'uploads/siswa/');

    if ($upload['success']) {
        $fotosiswa_path = $upload['path'];
    } else {
        $error = "Upload foto gagal: " . $upload['message'];
    }
}

// Insert ke DB jika tidak ada error
if (!$error) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO siswa (idkelas, NIS, namasiswa, username, password, fotosiswa)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("isssss", $idkelas, $NIS, $namasiswa, $username, $hashed_password, $fotosiswa_path);

    if ($stmt->execute()) {
        $_SESSION['register_success'] = "Pendaftaran siswa berhasil!";
        header("Location: index.php?hal=login_siswa");
        exit;
    } else {
        $error = "Gagal menyimpan data: " . $koneksi->error;
        // Hapus foto jika insert gagal
        if ($fotosiswa_path && file_exists($fotosiswa_path)) {
            unlink($fotosiswa_path);
        }
    }
    $stmt->close();
}

// Simpan pesan error dan redirect kembali ke form
$_SESSION['register_error'] = $error;
header("Location: index.php?hal=register_siswa");
exit;
