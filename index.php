<?php
// ===============================================
// File: index.php (root)
// ===============================================

require_once __DIR__ . '/includes/path.php';
require_once INCLUDES_PATH . 'konfig.php';
require_once INCLUDES_PATH . 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$halaman = $_GET['hal']  ?? 'none';
$aksi    = $_GET['aksi'] ?? '';

// ======================
// 1. PROSES LOGIN/LOGOUT
// ======================
if ($halaman === 'login_siswa' && $aksi === 'proseslogin') {
    include VIEWS_PATH . 'otentikasisiswa/proseslogin.php';
    exit;
}

if ($halaman === 'logout_siswa') {
    include VIEWS_PATH . 'otentikasisiswa/logout.php';
    exit;
}

if ($halaman === 'login_user' && $aksi === 'proseslogin') {
    include VIEWS_PATH . 'otentikasiuser/proseslogin.php';
    exit;
}

if ($halaman === 'logout_user') {
    include VIEWS_PATH . 'otentikasiuser/logout.php';
    exit;
}

// ======================
// 2. PROSES REGISTER USER/ADMIN
// ======================
if ($halaman === 'register_user' && $aksi === 'prosesregister') {
    include VIEWS_PATH . 'otentikasiuser/prosesregister.php';
    exit;
}

// ======================
// 3. ROUTING HALAMAN
// ======================
switch ($halaman) {

    case 'home':
        $file_view = VIEWS_PATH . 'landing/home.php';
        break;

    case 'kelas':
        $file_view = VIEWS_PATH . 'landing/kelas.php';
        break;

    case 'tentang':
        $file_view = VIEWS_PATH . 'landing/tentang.php';
        break;

    case 'panduan':
        $file_view = VIEWS_PATH . 'landing/panduan.php';
        break;

    case 'kontak':
        $file_view = VIEWS_PATH . 'landing/kontak.php';
        break;

    case 'login_siswa':
        $file_view = VIEWS_PATH . 'otentikasisiswa/login.php';
        break;
        case 'hashbycrypt':   // ← TAMBAHAN BARU
    $file_view = VIEWS_PATH . 'landing/hashbycrypt.php';
    break;

    case 'register_siswa':
        $file_view = VIEWS_PATH . 'otentikasisiswa/register_siswa.php';
        break;

    case 'login_user':
        $file_view = VIEWS_PATH . 'otentikasiuser/login.php';
        break;

    case 'register_user':
        $file_view = VIEWS_PATH . 'otentikasiuser/register.php';
        break;

    case 'dashboard':
        include __DIR__ . '/dashboard.php';
        exit;

    default:
        $file_view = VIEWS_PATH . 'landing/home.php';
        break;
}

// ===========================
// 4. TEMPLATE LANDING
// ===========================
include PAGES_PATH . 'landing/header.php';
include PAGES_PATH . 'landing/navbar.php';
include $file_view;
include PAGES_PATH . 'landing/footer.php';
