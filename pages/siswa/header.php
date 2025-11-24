<?php
// ==============================================
// File: pages/siswa/header.php (FINAL REVISI)
// Deskripsi: Header utama untuk layout SISWA (tanpa sidebar kiri)
// ==============================================

require_once __DIR__ . '/../../includes/path.php';
require_once INCLUDES_PATH . 'konfig.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= htmlspecialchars($site_name); ?> - Dashboard Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="<?= BASE_URL ?>asset/dist/img/logo.png" type="image/png">

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <link rel="stylesheet" href="<?= BASE_URL ?>asset/plugins/fontawesome/css/all.min.css">

    <link rel="stylesheet" href="<?= BASE_URL ?>asset/plugins/bootstrap/css/bootstrap.min.css">

    <link rel="stylesheet" href="<?= BASE_URL ?>asset/dist/css/adminlte.min.css">

    <link rel="stylesheet" href="<?= BASE_URL ?>asset/plugins/datatables/datatables.min.css">

    <style>
        /* Biar konten full lebar, tanpa ruang sidebar */
        .content-wrapper {
            background-color: #f4f6f9;
            /* REVISI: Mengubah padding dari 20px ke 0 untuk menghilangkan jarak internal */
            padding: 0 !important; 
            min-height: 100vh;
            margin-left: 0 !important;
        }

        /* Menghilangkan padding default pada section content */
        .content-wrapper .content {
            padding: 0;
        }

        /* Menghilangkan padding default Bootstrap/AdminLTE pada container di dalam konten utama */
        .content-wrapper .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .main-footer {
            background: #fff;
            border-top: 1px solid #dee2e6;
            padding: 10px;
            margin-left: 0 !important;
        }
    </style>
</head>

<body class="hold-transition layout-top-nav">
<div class="wrapper">