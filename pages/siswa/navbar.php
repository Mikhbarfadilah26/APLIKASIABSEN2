<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$namasiswa = $_SESSION['namasiswa'] ?? 'Siswa';
$nis       = $_SESSION['nis'] ?? '-';

if (!function_exists('judul_halaman_siswa')) {
    function judul_halaman_siswa()
    {
        $hal = $_GET['hal'] ?? 'dashboardsiswa';
        if ($hal === 'dashboardsiswa') return 'Dashboard Siswa';
        $parts = explode('/', $hal);
        return ucfirst(str_replace(['_', '-'], ' ', end($parts)));
    }
}
?>

<nav class="main-header navbar navbar-expand navbar-light" style="background-color: #e3f2fd;">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>

        <li class="nav-item d-none d-sm-inline-block">
            <a href="dashboard.php" class="nav-link">Beranda</a>
        </li>

        <li class="nav-item d-none d-sm-inline-block">
            <a href="dashboard.php?hal=historikehadiran" class="nav-link">Riwayat Kehadiran</a>
        </li>

        <!-- Running Text Inline -->
        <li class="nav-item ml-3 flex-grow-1 running-text-container">
            <div id="runningText">
                Selamat datang di aplikasi absen, <?= htmlspecialchars($namasiswa); ?>! Mohon segera mengisi form absen sesuai jadwal yang berlaku.
            </div>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <i class="fas fa-user-graduate"></i>
                <?= htmlspecialchars($namasiswa); ?> (NIS: <?= htmlspecialchars($nis); ?>)
            </a>
            <ul class="dropdown-menu dropdown-menu-right">
                <li>
                    <a class="dropdown-item"
                        href="<?= BASE_URL; ?>index.php?hal=home&aksi=logout"
                        onclick="return confirm('Yakin ingin logout?');">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</nav>

<div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <h5 class="m-0"><?= judul_halaman_siswa(); ?></h5>
    </div>
</div>

<style>
    /* Container running text */
    .running-text-container {
        overflow: hidden;
        max-width: 400px;
        display: flex;
        align-items: center;
    }

    /* Teks yang berjalan */
    #runningText {
        white-space: nowrap;
        display: inline-block;
        padding-left: 100%;
        animation: scrollText 20s linear infinite;
        color: #007bff;
        font-weight: 500;
    }

    /* Animasi */
    @keyframes scrollText {
        0% {
            transform: translateX(100%);
        }

        100% {
            transform: translateX(-100%);
        }
    }

    /* Media query untuk responsivitas */
    @media (max-width: 576px) {
        .small-box .inner h3 {
            font-size: 1.6rem;
        }

        .small-box p {
            font-size: 0.9rem;
        }

        .card-header h6 {
            font-size: 0.9rem;
        }
    }
</style>