<?php
// views/otentikasiuser/proseslogin.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../includes/koneksi.php';
require_once __DIR__ . '/../../includes/konfig.php';

if (!isset($koneksi)) {
    die('Koneksi database ($koneksi) tidak tersedia. Pastikan index.php sudah require koneksi.php');
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $password === '') {
    $_SESSION['login_error'] = 'Username dan password wajib diisi.';
    header('Location: index.php?hal=login_user');
    exit;
}

// Cari user
$stmt = $koneksi->prepare("SELECT * FROM user WHERE username = ? LIMIT 1");
if (!$stmt) {
    die('Query prepare gagal: ' . $koneksi->error);
}
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['login_error'] = 'Username tidak ditemukan.';
    header('Location: index.php?hal=login_user');
    exit;
}

$user = $result->fetch_assoc();

// ====== Cek password: hash / plain text ======
$storedPass = $user['password'];
$valid = false;

if (strpos($storedPass, '$2y$') === 0) {
    // password tersimpan dalam bentuk hash bcrypt
    if (password_verify($password, $storedPass)) {
        $valid = true;
    }
} else {
    // password plaintext
    if ($password === $storedPass) {
        $valid = true;
    }
}

if (!$valid) {
    $_SESSION['login_error'] = 'Password salah.';
    header('Location: index.php?hal=login_user');
    exit;
}

// =============================================
// Set session UNTUK ADMIN / GURU / OPERATOR
// =============================================
$_SESSION['iduser']   = $user['iduser'];
$_SESSION['username'] = $user['username'];
$_SESSION['namauser'] = $user['namauser'];
$_SESSION['foto']     = $user['fotouser'];
$_SESSION['role']     = trim($user['role']);   // isinya: admin / guru / operator

// Redirect ke dashboard (router backend)
header('Location: dashboard.php');
exit;
