<?php
// =======================================
// File: views/siswa/dashboardsiswa.php
// =======================================

if (session_status() === PHP_SESSION_NONE) session_start();

$nis        = $_SESSION['nis'] ?? '-';
$namaSiswa  = $_SESSION['namasiswa'] ?? 'Siswa';
$kelas      = $_SESSION['kelas'] ?? '-';

// Pakai timezone
date_default_timezone_set('Asia/Jakarta');
$tanggalSekarang = date('l, d F Y');

// Ambil pesan notifikasi dari session
$pesan_sukses = $_SESSION['pesan_sukses'] ?? '';
$pesan_error  = $_SESSION['pesan_error']  ?? '';
$pesan_info   = $_SESSION['pesan_info']   ?? '';

// Hapus session setelah ambil
unset($_SESSION['pesan_sukses'], $_SESSION['pesan_error'], $_SESSION['pesan_info']);
?>

<div class="content-wrapper">

  <!-- Header -->
  <section class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1>Dashboard Siswa</h1>
      <span class="text-muted"><?= htmlspecialchars($tanggalSekarang); ?> (WIB)</span>
      <div id="liveClock" style="font-weight: 600; font-size: 1.3rem;">--:--:--</div>
    </div>
  </section>

  <!-- Isi utama -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">

        <!-- Kartu sapaan -->
        <div class="col-md-12">
          <div class="card border-left-primary shadow-sm">
            <div class="card-body">
              <h4>Selamat datang, <?= htmlspecialchars($namaSiswa); ?> 👋</h4>
              <p><strong>NIS :</strong> <?= htmlspecialchars($nis); ?> | <strong>Kelas :</strong> <?= htmlspecialchars($kelas); ?></p>
              <p class="text-muted mb-0">
                Gunakan menu absen untuk melakukan absen masuk/pulang. Riwayat kehadiran bisa dilihat melalui menu riwayat.
              </p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</div>

<!-- Toast Notifikasi -->
<div aria-live="polite" aria-atomic="true" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
  <div id="toastContainer"></div>
</div>

<!-- CSS -->
<style>
#liveClock { font-size: 1.4rem; }
.toast-custom {
    min-width: 250px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}
</style>

<!-- JS -->
<script>
// ===== Jam Real Time =====
function updateClock() {
    const now = new Date();
    let h = String(now.getHours()).padStart(2,'0');
    let m = String(now.getMinutes()).padStart(2,'0');
    let s = String(now.getSeconds()).padStart(2,'0');
    document.getElementById('liveClock').textContent = h+':'+m+':'+s;
}
setInterval(updateClock, 1000);
updateClock();

// ===== Fungsi Toast =====
function showToast(message, type='success') {
    const colors = {
        'success': '#28a745',
        'error': '#dc3545',
        'info': '#17a2b8'
    };
    const icon = {
        'success': '✅',
        'error': '❌',
        'info': '⚠️'
    };
    const container = document.getElementById('toastContainer');

    const toast = document.createElement('div');
    toast.classList.add('toast', 'toast-custom', 'show');
    toast.style.background = colors[type] || '#007bff';
    toast.style.color = '#fff';
    toast.style.padding = '12px 18px';
    toast.style.marginBottom = '10px';
    toast.style.borderRadius = '8px';
    toast.style.fontWeight = '500';
    toast.innerHTML = icon[type] + ' ' + message;

    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.remove('show');
        toast.remove();
    }, 4000);
}

// ===== Tampilkan Notifikasi dari PHP =====
<?php if($pesan_sukses): ?>
    showToast("<?= addslashes($pesan_sukses); ?>", "success");
<?php endif; ?>
<?php if($pesan_error): ?>
    showToast("<?= addslashes($pesan_error); ?>", "error");
<?php endif; ?>
<?php if($pesan_info): ?>
    showToast("<?= addslashes($pesan_info); ?>", "info");
<?php endif; ?>
</script>
