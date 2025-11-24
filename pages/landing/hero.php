<?php
// ===============================================
// File: pages/landing/hero.php
// ===============================================

$background_image_url = $base_url . 'asset/dist/img/1.jpg';
?>

<!-- CSS RUNNING TEXT HERO -->
<style>
    .hero-running-text-container {
        overflow: hidden;
        width: 100%;
        max-width: 700px; /* agar tidak kepanjangan di layar besar */
        margin: 0 auto;
        position: relative;
        white-space: nowrap;
    }

    .hero-running-text {
        display: inline-block;
        padding-left: 100%;
        animation: heroRun 12s linear infinite;
        font-size: 1.25rem;
        color: #f8f9fa;
    }

    @keyframes heroRun {
        from { transform: translateX(0); }
        to   { transform: translateX(-100%); }
    }

    /* Pause kalau pointer diarahkan ke teks */
    .hero-running-text:hover {
        animation-play-state: paused;
    }
</style>

<div class="hero-section py-5 text-white" style="
    background-image: url('<?= $background_image_url ?>');
    background-size: cover;
    background-position: center;
    background-color: rgba(0, 0, 0, 0.4); 
    background-blend-mode: overlay;
    min-height: 300px;
">
    <div class="container text-center">

        <h1 class="display-4 fw-bold mb-3">
            Sistem Informasi Absensi Siswa
        </h1>

        <!-- RUNNING TEXT -->
        <div class="hero-running-text-container mb-4">
            <span class="hero-running-text">
                Kelola data kehadiran, rekapitulasi, dan informasi kelas dengan mudah dan cepat.
            </span>
        </div>

        <a href="<?= $base_url . '?hal=kelas'; ?>" class="btn btn-light btn-lg shadow-sm">
            Lihat Daftar Kelas
        </a>
    </div>
</div>
