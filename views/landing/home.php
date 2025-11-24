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

<div class="container-fluid my-4 px-4">
    <div class="row justify-content-center">

        <div class="col-lg-8">
            <h3 class="mb-4 border-bottom pb-2">Daftar Kelas Tersedia</h3>

            <?php if ($daftar_kelas && $daftar_kelas->num_rows > 0): ?>
                <?php while ($k = $daftar_kelas->fetch_assoc()): ?>

                    <?php  
                        // Gunakan foto default dari asset/dist/img/kelas.jpg
                        $foto = "asset/dist/img/kelas.jpg";
                    ?>

                    <div class="card mb-3 shadow-sm">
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

<!-- ===== Style Tambahan untuk Foto Kelas ===== -->
<style>
.kelas-foto {
    max-width: 180px; /* lebar lebih besar */
    height: auto;      /* proporsi tetap */
    border-radius: 10px;
    transition: transform 0.3s;
}

.kelas-foto:hover {
    transform: scale(1.05); /* efek hover sedikit membesar */
}

/* Responsive: foto lebih besar di mobile */
@media (max-width: 576px) {
    .kelas-foto {
        max-width: 120px;
    }
}
</style>
