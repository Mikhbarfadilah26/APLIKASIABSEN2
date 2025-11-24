<?php
// =======================================
// File: views/otentikasisiswa/logout.php
// =======================================

if (session_status() === PHP_SESSION_NONE) session_start();

session_unset();
session_destroy();

// Redirect TANPA output
header("Location: " . BASE_URL . "?hal=login_siswa");
exit;
