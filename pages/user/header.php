<?php
// pages/user/header.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../includes/konfig.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($site_name); ?> - Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">

  <!-- AdminLTE (CDN) -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

  <!-- ===========================================
       CUSTOM CSS UNTUK PERLEBAR SIDEBAR & KONTEN
       =========================================== -->
  <link rel="stylesheet" href="<?= BASE_URL; ?>asset/dist/css/custom.css">

</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
