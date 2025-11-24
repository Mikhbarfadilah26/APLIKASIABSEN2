<?php
// =======================================================
// File: dashboard.php (File utama setelah login)
// =======================================================

// --- DEBUG ERROR (opsional) ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// --- FILE WAJIB ---
require_once __DIR__ . '/includes/path.php';
require_once INCLUDES_PATH . 'konfig.php';
require_once INCLUDES_PATH . 'koneksi.php';

// --- SESSION ---
if (session_status() === PHP_SESSION_NONE) session_start();
require_once INCLUDES_PATH . 'ceksession.php';

// --- CEK ROLE LOGIN ---
$role = $_SESSION['role'] ?? null;

if (!in_array($role, ['admin', 'guru', 'siswa'])) {
    header("Location: index.php?hal=login_siswa");
    exit;
}

// --- PENENTUAN LAYOUT & FOLDER VIEW ---
switch ($role) {
    case 'admin':
    case 'guru':
        $layoutPath  = 'pages/user';     // header / navbar / sidebar admin & guru
        $viewFolder  = 'views/user';     // konten admin & guru
        $defaultPage = 'dashboarduser';  // file default admin dan guru
        break;

    case 'siswa':
        $layoutPath  = 'pages/siswa';    // header / navbar siswa
        $viewFolder  = 'views/siswa';    // konten siswa
        $defaultPage = 'dashboardsiswa'; // file default siswa
        break;
}

// --- AMBIL PARAMETER HALAMAN ---
$hal = $_GET['hal'] ?? $defaultPage;

// --- SANITASI INPUT (anti path traversal) ---
$hal = preg_replace('/[^a-zA-Z0-9_\-\/]/', '', $hal);

// --- PEMBENTUKAN PATH FILE VIEW ---
$halParts   = explode('/', $hal);
$fileName   = array_pop($halParts);
$folderPath = implode('/', $halParts);

// Contoh final path: BASE_PATH/views/siswa/formabsen.php
$filePath = BASE_PATH . '/' . $viewFolder . '/' .
           ($folderPath ? $folderPath . '/' : '') .
           $fileName . '.php';

// Jika file tidak ditemukan → fallback defaultPage
if (!file_exists($filePath)) {
    $filePath = BASE_PATH . '/' . $viewFolder . '/' . $defaultPage . '.php';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <?php include BASE_PATH . '/' . $layoutPath . '/header.php'; ?>
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- NAVBAR -->
    <?php include BASE_PATH . '/' . $layoutPath . '/navbar.php'; ?>

    <!-- SIDEBAR (khusus admin & guru) -->
    <?php if ($role !== 'siswa'): ?>
        <?php
            $sidebarGuru   = BASE_PATH . '/' . $layoutPath . '/sidebarguru.php';
            $sidebarDefault = BASE_PATH . '/' . $layoutPath . '/sidebar.php';

            if ($role === 'guru' && file_exists($sidebarGuru)) {
                include $sidebarGuru;
            } elseif (file_exists($sidebarDefault)) {
                include $sidebarDefault;
            }
        ?>
    <?php endif; ?>

    <!-- KONTEN UTAMA -->
    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid">
                <?php include $filePath; ?>
            </div>
        </section>
    </div>

    <!-- FOOTER -->
    <?php include BASE_PATH . '/' . $layoutPath . '/footer.php'; ?>

</div>
</body>
</html>
