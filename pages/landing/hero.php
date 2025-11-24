<?php
// ===============================================
// File: pages/landing/hero.php
// ===============================================

$background_image_1 = $base_url . 'asset/dist/img/1.jpg';
$background_image_2 = $base_url . 'asset/dist/img/ee.jpg';
$background_image_3 = $base_url . 'asset/dist/img/bisa.jpg';
?>

<!-- CSS HERO & RUNNING TEXT -->
<style>
    /* ===== HERO WRAPPER ===== */
    .hero-section {
        position: relative;
        overflow: hidden;
        min-height: 300px;
        color: #fff;
    }

    /* Layer dasar warna gelap sedikit */
    .hero-overlay-base {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.45);
        z-index: 1;
    }

    /* ===== BACKGROUND SLIDE DENGAN EFEK "WIPE" ===== */
    .hero-bg-slide {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        z-index: 0;
        animation: heroWipe 21s infinite;
    }

    .hero-bg-slide.slide-1 {
        background-image: url('<?= $background_image_1 ?>');
        animation-delay: 0s;
    }

    .hero-bg-slide.slide-2 {
        background-image: url('<?= $background_image_2 ?>');
        animation-delay: 7s; /* 1/3 dari 21s */
    }

    .hero-bg-slide.slide-3 {
        background-image: url('<?= $background_image_3 ?>');
        animation-delay: 14s; /* 2/3 dari 21s */
    }

    /* Efek "wipe/push" + fade */
    @keyframes heroWipe {
        0% {
            opacity: 0;
            clip-path: inset(0 0 0 100%); /* tertutup di kanan */
        }
        8% {
            opacity: 1;
            clip-path: inset(0 0 0 0);    /* full tampak */
        }
        30% {
            opacity: 1;
            clip-path: inset(0 0 0 0);
        }
        38% {
            opacity: 0;
            clip-path: inset(0 100% 0 0); /* tertutup di kiri */
        }
        100% {
            opacity: 0;
            clip-path: inset(0 100% 0 0);
        }
    }

    /* Konten di atas background */
    .hero-content {
        position: relative;
        z-index: 2;
    }

    /* ===== JUDUL BIRU SOFT TIMBUL ===== */
    .hero-title {
        font-size: 2.6rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 0.75rem;
        background: linear-gradient(120deg, #bfdbfe, #e0f2fe, #93c5fd);
        -webkit-background-clip: text;
        color: transparent;
        text-shadow: 0 4px 10px rgba(0,0,0,0.65);
    }

    .hero-subtitle {
        font-size: 0.95rem;
        color: #e5e7eb;
        margin-bottom: 1.4rem;
    }

    /* ===== RUNNING TEXT HERO — POLOS TANPA BINGKAI ===== */
    .hero-running-text-container {
        overflow: hidden;
        width: 100%;
        max-width: 700px;
        margin: 0 auto;
        position: relative;
        white-space: nowrap;
        /* tidak ada border-radius, tidak ada background, tidak ada shadow */
    }

    .hero-running-text {
        display: inline-block;
        padding-left: 100%;
        animation: heroRun 10s linear infinite;
        font-size: 1.1rem;
        color: #e5f0ff;
        font-weight: 500;
        text-shadow: 0 2px 4px rgba(0,0,0,0.4); /* biar tetap kebaca di atas foto */
    }

    @keyframes heroRun {
        from { transform: translateX(0); }
        to   { transform: translateX(-100%); }
    }

    .hero-running-text:hover {
        animation-play-state: paused;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .hero-title {
            font-size: 2rem;
        }
        .hero-running-text {
            font-size: 1rem;
        }
    }
</style>

<div class="hero-section py-5 text-white">
    <!-- 3 background berganti dengan efek wipe -->
    <div class="hero-bg-slide slide-1"></div>
    <div class="hero-bg-slide slide-2"></div>
    <div class="hero-bg-slide slide-3"></div>

    <!-- Overlay gelap tipis -->
    <div class="hero-overlay-base"></div>

    <div class="container text-center hero-content">
        <h1 class="hero-title">
            Sistem Informasi Absensi Siswa
        </h1>

        <p class="hero-subtitle">
            Monitoring kehadiran jadi lebih rapi, cepat, dan mudah diakses.
        </p>

        <!-- RUNNING TEXT (POLOS) -->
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
