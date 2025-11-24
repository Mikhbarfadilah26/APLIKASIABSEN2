<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once __DIR__ . '/../../includes/path.php';
require_once __DIR__ . '/../../includes/koneksi.php';

// Ambil data user login dari session
$foto_user = 'default.png';
$nama_user = $_SESSION['namauser'] ?? 'Pengguna';
$role_user = $_SESSION['role'] ?? 'guru'; // default guru
$iduser    = $_SESSION['iduser'] ?? 0;

// Ambil foto user jika ada
if ($iduser) {
  $stmt = $koneksi->prepare("SELECT fotouser FROM user WHERE iduser = ?");
  $stmt->bind_param("i", $iduser);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($row = $result->fetch_assoc()) {
    if (!empty($row['fotouser']) && file_exists(__DIR__ . '/../../uploads/user/' . $row['fotouser'])) {
      $foto_user = $row['fotouser'];
    }
  }
  $stmt->close();
}
?>

<!-- Sidebar Guru/Admin -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">

  <!-- Brand Logo -->
  <a href="<?= BASE_URL; ?>dashboard.php" class="brand-link text-center">
    <span class="brand-text font-weight-bold" style="font-size:1.3rem;">ABSENSI SISWA</span>
  </a>

  <div class="sidebar">

    <!-- Panel Profil -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
      <div class="image">
        <img src="<?= BASE_URL; ?>uploads/user/<?= htmlspecialchars($foto_user); ?>"
          class="img-circle elevation-2"
          style="width:35px; height:35px; object-fit:cover;">
      </div>
      <div class="info">
        <a href="<?= BASE_URL; ?>dashboard.php?hal=user/profil" class="d-block">
          <?= htmlspecialchars($nama_user); ?>
        </a>
        <small class="text-muted text-sm"><?= ucfirst($role_user); ?></small>
      </div>
    </div>

    <!-- MENU -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column">

        <li class="nav-item">
          <a href="<?= BASE_URL; ?>dashboard.php" class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= BASE_URL; ?>dashboard.php?hal=siswa/daftarsiswa" class="nav-link">
            <i class="nav-icon fas fa-user-graduate"></i>
            <p>Data Siswa</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= BASE_URL; ?>dashboard.php?hal=kelas/daftarkelas" class="nav-link">
            <i class="nav-icon fas fa-chalkboard"></i>
            <p>Data Kelas</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= BASE_URL; ?>dashboard.php?hal=kehadiran/daftarkehadiran" class="nav-link">
            <i class="nav-icon fas fa-user-clock"></i>
            <p>Kehadiran Harian</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= BASE_URL; ?>dashboard.php?hal=detilkehadiran/daftardetilkehadiran" class="nav-link">
            <i class="nav-icon fas fa-list-ul"></i>
            <p>Detil Kehadiran</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= BASE_URL; ?>dashboard.php?hal=laporan/daftarlaporan" class="nav-link">
            <i class="nav-icon fas fa-file-alt"></i>
            <p>Laporan Absensi</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= BASE_URL; ?>dashboard.php?hal=status_absen/daftarstatus_absen" class="nav-link">
            <i class="nav-icon fas fa-tags"></i>
            <p>Status Absen</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= BASE_URL; ?>dashboard.php?hal=polajadwal/daftarpolajadwal" class="nav-link">
            <i class="nav-icon fas fa-calendar-alt"></i>
            <p>Pola Jadwal</p>
          </a>
        </li>


        <!-- KHUSUS ADMIN ➜ Kelola User -->
        <?php if ($role_user === 'admin'): ?>
          <li class="nav-item">
            <a href="<?= BASE_URL; ?>dashboard.php?hal=user/daftaruser" class="nav-link">
              <i class="nav-icon fas fa-users-cog"></i>
              <p>Kelola User</p>
            </a>
          </li>
        <?php endif; ?>

      </ul>
    </nav>

  </div>
</aside>