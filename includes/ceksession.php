<?php
// ==============================================
// File: includes/ceksession.php
// Cek login untuk ADMIN / GURU / OPERATOR / SISWA
// ==============================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kalau belum login sama sekali
if (!isset($_SESSION['role'])) {
    header("Location: index.php?hal=home&pesan=belumlogin");
    exit;
}

// Role yang diijinkan
$allowed_roles = ['admin', 'guru', 'operator', 'siswa'];

if (!in_array($_SESSION['role'], $allowed_roles, true)) {
    // Role aneh → paksa logout
    session_unset();
    session_destroy();
    header("Location: index.php?hal=home&pesan=belumlogin");
    exit;
}

// Ambil data sesuai role
if ($_SESSION['role'] === 'siswa') {
    $idsiswa   = $_SESSION['idsiswa']  ?? null;
    $namasiswa = $_SESSION['namasiswa'] ?? 'Siswa';
    $kelas     = $_SESSION['kelas']    ?? '-';
} else {
    // admin / guru 
    $iduser   = $_SESSION['iduser']   ?? null;
    $namauser = $_SESSION['namauser'] ?? 'User';
}
