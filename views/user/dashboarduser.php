<?php
// views/user/dashboarduser.php
// Dashboard utama untuk ADMIN / GURU aplikasi ABSENSI

$namauser = $_SESSION['namauser'] ?? 'User';
$role     = $_SESSION['role'] ?? 'admin';

// Pastikan $koneksi ada (ambil dari koneksi utama)
global $koneksi;

// Statistik
$total_siswa  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM siswa"))['jml'] ?? 0;
$total_kelas  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM kelas"))['jml'] ?? 0;
$total_user   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM user"))['jml'] ?? 0;

$tgl_hari_ini = date('Y-m-d');
$q_absen_hari_ini = mysqli_query($koneksi,
  "SELECT COUNT(*) AS jml FROM kehadiran WHERE tanggal = '$tgl_hari_ini'"
);
$absen_hari_ini = 0;
if ($q_absen_hari_ini) {
  $absen_hari_ini = mysqli_fetch_assoc($q_absen_hari_ini)['jml'] ?? 0;
}

// Grafik 7 hari terakhir
$labels_tanggal = [];
$data_hadir     = [];

$q_grafik = mysqli_query($koneksi, "
  SELECT tanggal, COUNT(*) AS jumlah
  FROM kehadiran
  GROUP BY tanggal
  ORDER BY tanggal DESC
  LIMIT 7
");

if ($q_grafik) {
  while ($row = mysqli_fetch_assoc($q_grafik)) {
    $labels_tanggal[] = date('d/m', strtotime($row['tanggal']));
    $data_hadir[]     = (int)$row['jumlah'];
  }
  $labels_tanggal = array_reverse($labels_tanggal);
  $data_hadir     = array_reverse($data_hadir);
}

/*
|----------------------------------------------------
| SUSUN BOX STATISTIK BERDASARKAN ROLE
|----------------------------------------------------
*/
if ($role === 'admin') {
    // ADMIN → 4 box
    $statistik = [
      ['warna' => 'info',    'jumlah' => $total_siswa,    'label' => 'Total Siswa',    'ikon' => 'user-graduate',  'link' => 'siswa/daftarsiswa'],
      ['warna' => 'success', 'jumlah' => $total_kelas,    'label' => 'Total Kelas',    'ikon' => 'chalkboard',     'link' => 'kelas/daftarkelas'],
      ['warna' => 'warning', 'jumlah' => $absen_hari_ini, 'label' => 'Absen Hari Ini', 'ikon' => 'calendar-check', 'link' => 'kehadiran/daftarkehadiran'],
      ['warna' => 'danger',  'jumlah' => $total_user,     'label' => 'Total User',     'ikon' => 'users-cog',      'link' => 'user/daftaruser'],
    ];
    $colClass = 'col-xl-3 col-md-6 col-sm-12 mb-3'; // 4 kolom di layar besar
} else {
    // GURU → 3 box saja (tanpa Total User)
    $statistik = [
      ['warna' => 'info',    'jumlah' => $total_siswa,    'label' => 'Total Siswa',    'ikon' => 'user-graduate',  'link' => 'siswa/daftarsiswa'],
      ['warna' => 'success', 'jumlah' => $total_kelas,    'label' => 'Total Kelas',    'ikon' => 'chalkboard',     'link' => 'kelas/daftarkehadiran'],
      ['warna' => 'warning', 'jumlah' => $absen_hari_ini, 'label' => 'Absen Hari Ini', 'ikon' => 'calendar-check', 'link' => 'kehadiran/daftarkehadiran'],
    ];
    $colClass = 'col-xl-4 col-md-6 col-sm-12 mb-3'; // 3 kolom rata untuk guru
}
?>

<section class="content">
  <div class="container-fluid">

    <div class="row mb-3">
      <div class="col-12">
        <div class="alert alert-primary mb-0">
          <h5 class="mb-1">Selamat datang, <?= htmlspecialchars($namauser); ?> 👋</h5>
          <small>Anda login sebagai <strong><?= ucfirst(htmlspecialchars($role)); ?></strong></small>
        </div>
      </div>
    </div>

    <!-- STATISTIK BOX -->
    <div class="row">
      <?php foreach ($statistik as $item): ?>
      <div class="<?= $colClass ?>">
        <div class="small-box bg-<?= $item['warna'] ?>">
          <div class="inner">
            <h3><?= (int)$item['jumlah'] ?></h3>
            <p><?= $item['label'] ?></p>
          </div>
          <div class="icon">
            <i class="fas fa-<?= $item['ikon'] ?>"></i>
          </div>
          <a href="dashboard.php?hal=<?= $item['link'] ?>" class="small-box-footer">
            Lihat Selengkapnya <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- GRAFIK & INFO -->
    <div class="row">
      <div class="col-lg-7 col-12 mb-3">
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white">
            <h6 class="m-0">Grafik Kehadiran 7 Hari Terakhir</h6>
          </div>
          <div class="card-body" style="height:260px;">
            <canvas id="grafikAbsensi"></canvas>
          </div>
        </div>
      </div>

      <div class="col-lg-5 col-12">
        <div class="card shadow-sm mb-3">
          <div class="card-header bg-success text-white">
            <h6 class="m-0">Informasi Sistem</h6>
          </div>
          <div class="card-body">
            <ul class="list-unstyled mb-0">
              <li>• Total siswa terdaftar: <strong><?= (int)$total_siswa; ?></strong></li>
              <li>• Total kelas: <strong><?= (int)$total_kelas; ?></strong></li>
              <li>• Total user (admin/guru/operator): <strong><?= (int)$total_user; ?></strong></li>
              <li>• Kehadiran tercatat hari ini: <strong><?= (int)$absen_hari_ini; ?></strong></li>
            </ul>
          </div>
        </div>

        <div class="card shadow-sm">
          <div class="card-header bg-warning text-white">
            <h6 class="m-0">Tips Penggunaan</h6>
          </div>
          <div class="card-body">
            <ul class="mb-0">
              <li>Pastikan data <strong>kelas</strong> dan <strong>siswa</strong> sudah lengkap sebelum membuat jadwal dan absensi.</li>
              <li>Gunakan menu <strong>Kehadiran</strong> untuk melihat rekap per hari.</li>
              <li>Gunakan menu <strong>Laporan</strong> untuk cetak rekap kehadiran per periode.</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<script>
const ctx = document.getElementById('grafikAbsensi').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: <?= json_encode($labels_tanggal); ?>,
    datasets: [{
      label: 'Jumlah Kehadiran',
      data: <?= json_encode($data_hadir); ?>,
      borderWidth: 2,
      fill: false,
      tension: 0.3
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
      y: { beginAtZero: true }
    }
  }
});
</script>

<style>
@media (max-width: 576px) {
  .small-box .inner h3 { font-size: 1.6rem; }
  .small-box p { font-size: 0.9rem; }
  .card-header h6 { font-size: 0.9rem; }
}
</style>
