<?php
// File: pages/landing/navbar.php

$hal = $_GET['hal'] ?? 'home';
?>
<style>
    .navbar-brand {
        display: flex;
        align-items: center;
    }

    .running-text-container {
        width: 250px;
        overflow: hidden;
        position: relative;
        margin-left: 0.5rem;
    }

    .running-text {
        display: inline-block;
        white-space: nowrap;
        padding-left: 100%;
        animation: runningText 15s linear infinite;
        font-weight: bold;
        font-size: 1rem;
        color: #1d4ed8 !important;
    }

    @keyframes runningText {
        from { transform: translateX(0%); }
        to   { transform: translateX(-100%); }
    }

    .running-text:hover {
        animation-play-state: paused;
    }

    .navbar-soft {
        background-color: #e8f0ff !important;
        border-bottom: 1px solid #c7d5f5;
        padding-top: .75rem;
        padding-bottom: .75rem;
    }

    .navbar-soft .nav-link {
        color: #1d4ed8 !important;
        font-weight: 500;
        padding: 0 1rem !important;
        transition: 0.2s;
    }

    .navbar-soft .nav-link.active {
        color: #0a2e8a !important;
        background-color: #d1e3ff;
        border-radius: 5px;
        font-weight: 700;
    }
</style>

<nav class="main-header navbar navbar-expand-lg navbar-soft">
    <div class="container">

        <!-- BRAND + TEXT BERJALAN -->
        <a href="<?= BASE_URL ?>" class="navbar-brand">
            <img src="<?= BASE_URL ?>asset/dist/img/smk.png"
                alt="Logo"
                class="brand-image img-circle elevation-3"
                style="width:35px; height:35px; object-fit:cover;">

            <div class="running-text-container">
                <span class="running-text">Absensi Siswa SMK NEGERI 1 Karang Baru</span>
            </div>
        </a>

        <!-- TOGGLER -->
        <button class="navbar-toggler" type="button"
            data-toggle="collapse" data-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="navbarCollapse">

            <!-- Left menu -->
            <ul class="navbar-nav mr-auto">

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>?hal=home"
                       class="nav-link <?= ($hal=='home'?'active':'') ?>">Beranda</a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>?hal=panduan"
                       class="nav-link <?= ($hal=='panduan'?'active':'') ?>">Panduan</a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>?hal=tentang"
                       class="nav-link <?= ($hal=='tentang'?'active':'') ?>">Tentang</a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>?hal=kontak"
                       class="nav-link <?= ($hal=='kontak'?'active':'') ?>">Kontak</a>
                </li>

                <!-- FIX: HASH BCRYPT TEMPELATAN YANG SALAH DULU -->
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>?hal=hashbycrypt"
                       class="nav-link <?= ($hal=='hashbycrypt'?'active':'') ?>">
                        Hash BCRYPT
                    </a>
                </li>

            </ul>

            <!-- Right menu -->
            <ul class="navbar-nav ml-auto align-items-lg-center">

                <!-- Dropdown Register -->
                <li class="nav-item dropdown mr-2">
                    <a class="btn btn-success btn-sm dropdown-toggle"
                       href="#" id="registerDropdown"
                       role="button" data-toggle="dropdown"
                       aria-haspopup="true" aria-expanded="false">
                        Register
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="<?= BASE_URL ?>?hal=register_siswa">Siswa</a>
                        <a class="dropdown-item" href="<?= BASE_URL ?>?hal=register_user">User</a>
                    </div>
                </li>

                <li class="nav-item mr-2">
                    <a href="<?= BASE_URL ?>?hal=login_siswa"
                       class="btn btn-primary btn-sm">Login Siswa</a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>?hal=login_user"
                       class="btn btn-danger btn-sm">Login User</a>
                </li>

            </ul>

        </div>
    </div>
</nav>
