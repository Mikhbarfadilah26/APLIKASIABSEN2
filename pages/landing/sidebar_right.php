<?php
// ===============================================
// SIDEBAR KANAN FINAL – Aplikasi Absensi Siswa
// ===============================================

// Contoh data statistik dummy untuk absensi
$statistik = [
    'total_siswa' => 150,
    'total_kelas' => 7,
    'hari_ini_hadir' => 145,
    'jumlah_guru' => 12
];

$filter_kelas = [
    "X RPL",
    "XI RPL",
    "XII RPL",
    "X TKJ",
    "XII TAV"
];
?>

<style>
    .sidebar-right {
        background: #e9f7ef !important; /* hijau soft pastel */
        border-left: 4px solid #a3d9b1; 
        border-radius: 10px;
        color: #2e4b3a;
    }

    .sidebar-right h5, 
    .sidebar-right h6 {
        color: #2e7d5f;
    }

    .sidebar-right i {
        color: #4f9d77 !important;
    }

    .sidebar-right .badge.bg-secondary {
        background-color: #a5d6b1 !important;
        color: #0f3f2d !important;
    }

    .sidebar-right .badge.bg-success {
        background-color: #7acb8a !important;
    }

    .sidebar-right hr {
        border-color: #cfe9db;
    }
</style>

<div class="sidebar-right p-3 shadow-sm rounded">

    <h5 class="fw-bold">Informasi Sistem</h5>
    <p class="small">
        Sistem informasi absensi dan kehadiran siswa SMK.<br>
        Pastikan rekapitulasi data akurat.
    </p>

    <hr>

    <h6 class="fw-bold mt-3">Statistik Hari Ini</h6>
    <ul class="list-unstyled small">
        <li class="mb-1">
            <i class="fas fa-users me-2"></i> 
            Total Siswa Terdaftar: <strong><?= number_format($statistik['total_siswa']) ?></strong>
        </li>
        <li class="mb-1">
            <i class="fas fa-chalkboard-teacher me-2"></i> 
            Total Kelas Aktif: <strong><?= $statistik['total_kelas'] ?></strong>
        </li>
        <li class="mb-1">
            <i class="fas fa-check-circle me-2"></i> 
            Siswa Hadir Hari Ini: <strong><?= $statistik['hari_ini_hadir'] ?></strong>
        </li>
    </ul>

    <hr>

    <h6 class="fw-bold mt-3">Filter Kelas RPL</h6>
    <div class="tag-cloud">
        <?php foreach ($filter_kelas as $kelas): ?>
            <span class="badge bg-secondary mb-1"><?= $kelas ?></span>
        <?php endforeach; ?>
    </div>

    <hr>

    <h6 class="fw-bold mt-3">Status Sistem</h6>
    <p class="small">
        <span class="badge bg-success">Online</span> Database & Web Server Aktif.
    </p>

    <p class="small">
        Waktu Server: <?= date('H:i') ?> WIB
    </p>

</div>
