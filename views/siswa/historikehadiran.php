<?php
// ==============================================
// File: views/siswa/historikehadiran.php
// Deskripsi: Tabel riwayat kehadiran siswa (dengan logika baru)
// ==============================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../includes/path.php';
require_once INCLUDES_PATH . 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: index.php?hal=login_siswa");
    exit;
}

$idsiswa = $_SESSION['idsiswa'] ?? 0;

// ============================
// Ambil data kehadiran
// ============================
$sql = "
    SELECT 
        a.idabsen,
        a.tanggal,
        a.jammasuk,
        a.jamkeluar,
        s.nama_status AS status,
        a.keterangan
    FROM absen a
    LEFT JOIN status_absen s ON a.id_status = s.id_status
    WHERE a.idsiswa = ?
    ORDER BY a.tanggal DESC, a.idabsen DESC
";

$stmt = $koneksi->prepare($sql);
if (!$stmt) {
    die('Query prepare gagal: ' . $koneksi->error);
}

$stmt->bind_param('i', $idsiswa);
$stmt->execute();
$riwayat = $stmt->get_result();
?>

<div class="container-fluid">
  <div class="card shadow-sm">
    <div class="card-header">
      <h5 class="mb-0">Riwayat Kehadiran</h5>
    </div>

    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover table-sm">
          <thead class="thead-light text-center">
            <tr>
              <th>No</th>
              <th>Tanggal</th>
              <th>Jam Masuk</th>
              <th>Jam Pulang</th>
              <th>Status</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody>

            <?php if ($riwayat->num_rows === 0): ?>
              <tr>
                <td colspan="6" class="text-center text-muted">Belum ada data kehadiran.</td>
              </tr>
            <?php else: ?>
              <?php $no = 1; ?>
              <?php while ($row = $riwayat->fetch_assoc()): ?>
                <?php
                  // Warna baris berdasarkan status
                  $classStatus = '';
                  if ($row['keterangan'] === 'Hadir' && empty($row['jamkeluar'])) {
                      $displayStatus = 'Sedang Hadir';
                      $classStatus = 'table-warning';
                  } elseif (strtolower($row['keterangan']) === 'izin') {
                      $displayStatus = 'Izin';
                      $classStatus = 'table-info';
                  } elseif (strtolower($row['keterangan']) === 'sakit') {
                      $displayStatus = 'Sakit';
                      $classStatus = 'table-danger';
                  } else {
                      $displayStatus = $row['status'] ?? '-';
                      $classStatus = 'table-success';
                  }

                  $jamMasuk  = $row['jammasuk'] ?? '-';
                  $jamPulang = $row['jamkeluar'] ?? '-';
                ?>
                <tr class="text-center <?= $classStatus; ?>">
                  <td><?= $no++; ?></td>
                  <td><?= htmlspecialchars($row['tanggal']); ?></td>
                  <td><?= htmlspecialchars($jamMasuk); ?></td>
                  <td><?= htmlspecialchars($jamPulang); ?></td>
                  <td><?= htmlspecialchars($displayStatus); ?></td>
                  <td><?= htmlspecialchars($row['keterangan'] ?? '-'); ?></td>
                </tr>
              <?php endwhile; ?>
            <?php endif; ?>

          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Optional: Tambah sedikit CSS agar lebih estetik -->
<style>
.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.1);
    transition: 0.2s;
}

.card-header h5 {
    font-weight: 600;
    color: #007bff;
}

.table td, .table th {
    vertical-align: middle;
}

.table-warning {
    background-color: #fff3cd !important;
}
.table-info {
    background-color: #d1ecf1 !important;
}
.table-danger {
    background-color: #f8d7da !important;
}
.table-success {
    background-color: #d4edda !important;
}
</style>
