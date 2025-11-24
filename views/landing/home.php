<?php
// ===============================================
// File: views/landing/home.php
// Dinamis: Daftar kelas dengan foto default lebih besar
// ===============================================

// Query ambil kelas
$query = "
    SELECT idkelas, namakelas
    FROM kelas
    ORDER BY namakelas ASC
    LIMIT 12
";

$daftar_kelas = $koneksi->query($query);

// Hero Section
$heroFile = PAGES_PATH . 'landing/hero.php';
if (file_exists($heroFile)) {
    include_once $heroFile;
}
?>

<div class="container-fluid my-4 px-4 home-kelas-container">
    <div class="row justify-content-center">

        <div class="col-lg-8">

            <!-- JUDUL RUNNING TEXT -->
            <div class="running-title-wrapper mb-3">
                <div class="running-title-track">
                    <span class="running-title-text">
                        Daftar Kelas Tersedia &nbsp;&bull;&nbsp; Daftar Kelas Tersedia &nbsp;&bull;&nbsp; Daftar Kelas Tersedia
                    </span>
                </div>
            </div>

            <?php if ($daftar_kelas && $daftar_kelas->num_rows > 0): ?>
                <?php while ($k = $daftar_kelas->fetch_assoc()): ?>

                    <?php  
                        // Gunakan foto default dari asset/dist/img/kelas.jpg
                        $foto = "asset/dist/img/kelas.jpg";
                    ?>

                    <div class="card mb-3 shadow-sm card-kelas-soft">
                        <div class="row g-0 align-items-center">

                            <!-- FOTO DEFAULT LEBIH BESAR -->
                            <div class="col-md-3 text-center py-3">
                                <img 
                                    src="<?= BASE_URL . $foto ?>" 
                                    alt="Foto Kelas"
                                    class="img-fluid kelas-foto"
                                >
                            </div>

                            <!-- DETAIL -->
                            <div class="col-md-9">
                                <div class="card-body py-3">
                                    <h5 class="card-title mb-1 font-weight-bold">
                                        <?= htmlspecialchars($k['namakelas']); ?>
                                        <small class="text-muted ml-2">
                                            [ID: <?= htmlspecialchars($k['idkelas']); ?>]
                                        </small>
                                    </h5>

                                    <p class="card-text mb-3 small text-muted">
                                        Klik detail untuk melihat riwayat absen di kelas ini.
                                    </p>

                                    <a href="<?= BASE_URL ?>?hal=kelas&id=<?= $k['idkelas'] ?>" 
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-search"></i> Lihat Detail Kelas
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-muted">Belum ada data kelas tersedia.</p>
            <?php endif; ?>
        </div>

        <div class="col-lg-4 mt-4 mt-lg-0">
            <?php
            $sidebarFile = PAGES_PATH . 'landing/sidebar_right.php';
            if (file_exists($sidebarFile)) {
                include_once $sidebarFile;
            } else {
                echo '<div class="text-muted small">Sidebar belum tersedia.</div>';
            }
            ?>
        </div>

    </div>
</div>

<!-- ===== Style Tambahan untuk Foto & Card Kelas ===== -->
<style>
/* Background container biru soft */
.home-kelas-container {
    background: linear-gradient(135deg, #e0f2ff 0%, #ffffff 55%, #e5f0ff 100%);
    border-radius: 18px;
    padding-top: 16px;
    padding-bottom: 16px;
}

/* RUNNING TITLE */
.running-title-wrapper {
    overflow: hidden;
    border-radius: 999px;
    background: rgba(224, 242, 255, 0.9); /* biru sangat soft */
    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.06);
    border: 1px solid rgba(147, 197, 253, 0.7);
}

.running-title-track {
    white-space: nowrap;
    animation: runningTitle 12s linear infinite; /* LEBIH CEPAT */
}

.running-title-text {
    display: inline-block;
    padding: 8px 20px;
    font-weight: 700;
    font-size: 1.05rem;
    letter-spacing: 0.03em;
    text-shadow: 0 2px 4px rgba(15, 23, 42, 0.2);
    /* gradasi warna masih lembut tapi lebih ke nuansa biru */
    background: linear-gradient(90deg,
        #38bdf8,
        #60a5fa,
        #a855f7,
        #22c55e,
        #facc15,
        #fb7185,
        #38bdf8
    );
    background-size: 300% 100%;
    -webkit-background-clip: text;
    color: transparent;
    animation: runningTitle 12s linear infinite, rainbowText 7s ease-in-out infinite;
}

/* Pause di hover */
.running-title-wrapper:hover .running-title-track,
.running-title-wrapper:hover .running-title-text {
    animation-play-state: paused;
}

/* Animasi jalan horizontal – mulai dari sisi kanan (ujung) ke kiri */
@keyframes runningTitle {
    0%   { transform: translateX(100%); }
    100% { transform: translateX(-50%); }
}

/* Animasi gradasi warna text */
@keyframes rainbowText {
    0%   { background-position: 0% 50%; }
    50%  { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Card dengan nuansa biru soft lembut */
.card-kelas-soft {
    background: #f3f7ff;
    border: 1px solid #d3e3ff;
    border-radius: 14px;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

.card-kelas-soft:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    border-color: #b8cffc;
}

/* Judul */
.card-kelas-soft .card-title {
    color: #1f3a63;
}

/* Teks kecil */
.card-kelas-soft .card-text.small {
    color: #4b5563 !important;
}

/* Foto kelas */
.kelas-foto {
    max-width: 180px; 
    height: auto;
    border-radius: 12px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 6px 15px rgba(15, 23, 42, 0.08);
}

.kelas-foto:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.16);
}

/* Responsive: foto lebih besar di mobile */
@media (max-width: 576px) {
    .kelas-foto {
        max-width: 120px;
    }

    .running-title-text {
        font-size: 0.95rem;
        padding: 7px 16px;
    }
}
</style>
