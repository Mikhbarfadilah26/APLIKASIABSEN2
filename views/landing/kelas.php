<?php
// =======================================
// File: views/landing/kelas.php
// Deskripsi: Daftar Kelas untuk halaman landing
// =======================================

// Query ambil kelas
$queryKelas = "
  SELECT *
  FROM kelas
  ORDER BY idkelas DESC
  LIMIT 12
";
$kelas = $koneksi->query($queryKelas);
?>

<h3 class="mb-4 border-bottom pb-2">Daftar Kelas</h3>

<?php if ($kelas && $kelas->num_rows > 0): ?>
  <div class="row row-cols-1 row-cols-md-3 g-3">
    <?php while ($k = $kelas->fetch_assoc()): ?>
      <div class="col">
        <div class="card shadow-sm h-100">

          <?php 
          $fotoKelas = __DIR__ . '/../../uploads/kelas/' . ($k['fotokelas'] ?? '');
          if (!empty($k['fotokelas']) && file_exists($fotoKelas)): ?>
            <img src="<?= $base_url . 'uploads/kelas/' . $k['fotokelas']; ?>"
                 class="card-img-top"
                 alt="<?= htmlspecialchars($k['namakelas']); ?>">
          <?php else: ?>
            <img src="<?= $base_url . 'assets/dist/img/placeholder.png'; ?>"
                 class="card-img-top"
                 alt="No Image">
          <?php endif; ?>

          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($k['namakelas']); ?></h5>
            <a href="<?= $base_url . '?hal=detilkelas&id=' . $k['idkelas']; ?>"
               class="btn btn-sm btn-primary">
              Lihat Detail Kelas
            </a>
          </div>

        </div>
      </div>
    <?php endwhile; ?>
  </div>
<?php else: ?>
  <p class="text-muted">Belum ada kelas yang tersedia.</p>
<?php endif; ?>
