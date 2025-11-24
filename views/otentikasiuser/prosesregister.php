<?php
// views/otentikasiuser/prosesregister.php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?hal=register_user');
    exit;
}

require_once INCLUDES_PATH . 'koneksi.php';
require_once INCLUDES_PATH . 'fungsivalidasi.php';
require_once INCLUDES_PATH . 'fungsiupload.php';

// Ambil input
$role = sanitize_input($_POST['level'] ?? '');
$namauser = sanitize_input($_POST['namauser'] ?? '');
$username = sanitize_input($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$nohp = sanitize_input($_POST['nohp'] ?? '');

// Validasi dasar
$error_message = '';
if (!$role || !$namauser || !$username || !$password || !$nohp) {
    $error_message = "Semua field wajib diisi.";
} elseif (strlen($password) < 6) {
    $error_message = "Password minimal 6 karakter.";
}

// Cek username unik
if (empty($error_message)) {
    $stmt_check = $koneksi->prepare("SELECT username FROM user WHERE username=?");
    $stmt_check->bind_param("s", $username);
    $stmt_check->execute();
    $stmt_check->store_result();
    if ($stmt_check->num_rows > 0) {
        $error_message = "Username sudah digunakan, silakan pilih yang lain.";
    }
    $stmt_check->close();
}

// Upload foto opsional
$fotouser_path = NULL;
if (empty($error_message) && isset($_FILES['fotouser']) && $_FILES['fotouser']['error'] === UPLOAD_ERR_OK) {
    $upload = upload_file($_FILES['fotouser'], 'uploads/user/');
    if ($upload['success']) {
        $fotouser_path = $upload['path'];
    } else {
        $error_message = "Gagal upload foto: " . $upload['message'];
    }
}

// Insert ke DB
if (empty($error_message)) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt_insert = $koneksi->prepare("INSERT INTO user (username, password, nohp, namauser, fotouser, role) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt_insert->bind_param("ssssss", $username, $hashed_password, $nohp, $namauser, $fotouser_path, $role);

    if ($stmt_insert->execute()) {
        $_SESSION['register_success'] = "User berhasil ditambahkan dengan role $role!";
        header('Location: index.php?hal=register_user');
        exit;
    } else {
        if ($fotouser_path && file_exists($fotouser_path)) unlink($fotouser_path);
        $error_message = "Gagal menyimpan data: " . $koneksi->error;
    }
    $stmt_insert->close();
}

// Jika error
$_SESSION['register_error'] = $error_message;
header('Location: index.php?hal=register_user');
exit;
