<?php
require_once __DIR__ . '/../../includes/path.php';
require_once INCLUDES_PATH . 'konfig.php';

// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke halaman landing home
header("Location: " . BASE_URL . "index.php?hal=home&pesan=logout");
exit;
