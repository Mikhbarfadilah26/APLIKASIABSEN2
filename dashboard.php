<?php
// =======================================================
// File: dashboard.php (Router Utama Backend)
// =======================================================

// --- DEBUG ERROR (opsional, bisa dimatikan di produksi) ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// --- FILE WAJIB ---
require_once __DIR__ . '/includes/path.php';
require_once INCLUDES_PATH . 'konfig.php';
require_once INCLUDES_PATH . 'koneksi.php';

// --- SESSION ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once INCLUDES_PATH . 'ceksession.php';

// --- CEK ROLE LOGIN ---
$role = $_SESSION['role'] ?? null;

if (!in_array($role, ['admin', 'guru', 'siswa'])) {
    header("Location: index.php?hal=login_siswa");
    exit;
}

/*
|-------------------------------------------------------------
| PENENTUAN LAYOUT & FOLDER VIEW PER ROLE
|-------------------------------------------------------------
| - admin : layout pages/user, view di views/user
| - guru  : layout pages/user, view di views/user
| - siswa : layout pages/siswa, view di views/siswa
*/
switch ($role) {
    case 'admin':
    case 'guru':
        $layoutPath  = 'pages/user';        // header/navbar/sidebar/footer
        $viewFolder  = 'views/user';        // file tampilan admin & guru
        $defaultPage = 'dashboarduser';     // file: views/user/dashboarduser.php
        break;

    case 'siswa':
        $layoutPath  = 'pages/siswa';
        $viewFolder  = 'views/siswa';
        $defaultPage = 'dashboardsiswa';    // file: views/siswa/dashboardsiswa.php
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

$filePath = BASE_PATH . '/' . $viewFolder . '/'
          . ($folderPath ? $folderPath . '/' : '')
          . $fileName . '.php';

// --- CEK APAKAH INI FILE "PROSES*" ---
$isProcessFile = (strpos($fileName, 'proses') === 0);

// --- JIKA FILE PROSES, LANGSUNG EKSEKUSI TANPA HTML WRAPPER ---
if ($isProcessFile && file_exists($filePath)) {
    include $filePath;  // contoh: views/siswa/prosesabsen.php
    exit;               // pastikan tidak lanjut render HTML
}

// --- JIKA FILE TAMPILAN TIDAK ADA → FALLBACK KE DEFAULT PAGE ---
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

    <?php include BASE_PATH . '/' . $layoutPath . '/navbar.php'; ?>

    <?php if ($role !== 'siswa'): ?>
        <?php
        $sidebarGuru    = BASE_PATH . '/' . $layoutPath . '/sidebarguru.php';
        $sidebarDefault = BASE_PATH . '/' . $layoutPath . '/sidebar.php';

        if ($role === 'guru' && file_exists($sidebarGuru)) {
            include $sidebarGuru;
        } elseif (file_exists($sidebarDefault)) {
            include $sidebarDefault;
        }
        ?>
    <?php endif; ?>

    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid">
                <?php include $filePath; ?>
            </div>
        </section>
    </div>

    <?php include BASE_PATH . '/' . $layoutPath . '/footer.php'; ?>

</div>
</body>
</html>
