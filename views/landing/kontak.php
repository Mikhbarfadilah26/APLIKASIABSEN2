<?php
// ====================================================
// File: views/landing/kontak.php
// Deskripsi: Halaman kontak untuk aplikasi absensi siswa
// ====================================================

require_once __DIR__ . '/../../includes/path.php';
require_once INCLUDES_PATH . 'konfig.php';

// Informasi sekolah / admin absensi
$nama_sekolah = "SMK Negeri 1 Karang Baru"; // nama sekolah
$email_admin  = "absensi@smkn1karangbaru.sch.id"; // email admin absensi
$telepon      = "0812-3456-7890"; // nomor telepon sekolah
?>

<div class="d-flex flex-column min-vh-100">

  <main class="flex-fill d-flex align-items-center justify-content-center">
    <div class="container py-4">
      <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
          <div class="card shadow-lg border-0">
            <div class="card-body p-4">
              
              <h3 class="text-center mb-1 border-bottom pb-2">Kontak Admin Absensi</h3>
              
              <p class="text-center text-muted mb-3">
                <?= htmlspecialchars($nama_sekolah); ?><br>
                Email: <a href="mailto:<?= htmlspecialchars($email_admin); ?>"><?= htmlspecialchars($email_admin); ?></a><br>
                Telp: <?= htmlspecialchars($telepon); ?>
              </p>
              
              <p class="text-center mb-4 text-muted">
                Jika ada kendala terkait absensi, silakan kirim pesan melalui formulir di bawah ini.
              </p>

              <form method="POST" action="<?= BASE_URL ?>index.php?hal=kontak">
                <div class="mb-3">
                  <label for="nama" class="form-label">Nama</label>
                  <input type="text" id="nama" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" id="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                  <label for="pesan" class="form-label">Pesan / Kendala Absensi</label>
                  <textarea id="pesan" name="pesan" class="form-control" rows="4" required></textarea>
                </div>

                <div class="d-grid">
                  <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                </div>
              </form>

              <div class="text-center mt-3">
                <a href="<?= BASE_URL ?>">← Kembali ke Dashboard</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

</div>
