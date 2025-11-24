<?php
// =======================================
// File: views/siswa/formabsen.php
// =======================================

if (session_status() === PHP_SESSION_NONE) session_start();

$nis    = $_SESSION['nis'] ?? '-';
$nama   = $_SESSION['namasiswa'] ?? 'Siswa';
$kelas  = $_SESSION['kelas'] ?? '-';
$idsiswa = $_SESSION['idsiswa'] ?? 0;

// Ambil pesan notifikasi dari session
$pesan_sukses = $_SESSION['pesan_sukses'] ?? '';
$pesan_error  = $_SESSION['pesan_error']  ?? '';
$pesan_info   = $_SESSION['pesan_info']   ?? '';
unset($_SESSION['pesan_sukses'], $_SESSION['pesan_error'], $_SESSION['pesan_info']);

date_default_timezone_set('Asia/Jakarta');
$tanggal = date('Y-m-d');
$jamSekarang = date('H:i:s');

require_once dirname(__DIR__, 2) . '/includes/koneksi.php';

// ==========================
// Ambil absen hari ini
// ==========================
$stmt = $koneksi->prepare("SELECT * FROM absen WHERE idsiswa=? AND tanggal=?");
$stmt->bind_param("is", $idsiswa, $tanggal);
$stmt->execute();
$dataAbsen = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Tentukan kondisi form
$bolehMasuk  = !$dataAbsen; // belum absen sama sekali
$bolehPulang = $dataAbsen && empty($dataAbsen['jamkeluar']) && strtolower($dataAbsen['keterangan']) === 'hadir';
$formAbsenVisible = $bolehMasuk || $bolehPulang;
?>

<style>
.card-absen { border-radius: 12px; box-shadow: 0 3px 15px rgba(0,0,0,0.08); overflow: hidden; }
.absen-header { background: linear-gradient(45deg,#007bff,#0056b3); color: #fff; padding: 18px 20px; }
.absen-title { font-size: 1.4rem; margin:0; font-weight:600; }
.btn-absen { min-width:160px; font-size:1.05rem; font-weight:600; padding:10px 18px; border-radius:8px; transition:0.2s; }
.btn-masuk { background:#28a745; border-color:#28a745; }
.btn-masuk:hover { background:#1f8a38; }
.btn-pulang { background:#dc3545; border-color:#dc3545; }
.btn-pulang:hover { background:#c82333; }
.info-label { color:#6c757d; font-weight:500; }
#liveClock { font-size:1.7rem; font-weight:bold; letter-spacing:1px; }
#toastContainer { position: fixed; top: 20px; right: 20px; z-index: 9999; }
.toast-custom { min-width:250px; padding:12px 18px; border-radius:8px; color:#fff; font-weight:500; margin-bottom:10px; box-shadow:0 2px 10px rgba(0,0,0,0.2); }
</style>

<?php if($formAbsenVisible): ?>
<div class="card card-absen mt-3">
    <div class="absen-header">
        <h3 class="absen-title"><i class="fas fa-fingerprint mr-2"></i>Form Absen Siswa</h3>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <p class="mb-1"><span class="info-label">Nama:</span> <strong><?= htmlspecialchars($nama); ?></strong></p>
                <p class="mb-1"><span class="info-label">NIS:</span> <strong><?= htmlspecialchars($nis); ?></strong></p>
                <p class="mb-1"><span class="info-label">Kelas:</span> <strong><?= htmlspecialchars($kelas); ?></strong></p>
                <p class="mb-1"><span class="info-label">Tanggal:</span> <strong><?= date('l, d F Y'); ?> (WIB)</strong></p>
            </div>
            <div class="col-md-6 text-md-right text-center mt-3 mt-md-0">
                <span class="text-muted">Jam Sekarang</span>
                <div id="liveClock">--:--:--</div>
            </div>
        </div>

        <hr>

        <form id="formAbsen" action="/APLIKASIIKHBAR2/views/siswa/prosesabsen.php" method="POST">
            <input type="hidden" name="nis" value="<?= htmlspecialchars($nis); ?>">
            <input type="hidden" name="kelas" value="<?= htmlspecialchars($kelas); ?>">
            <input type="hidden" name="tipe_absen" id="tipe_absen">

            <div class="form-group">
                <label class="info-label">Keterangan Kehadiran</label>
                <select name="keterangan" id="keterangan" class="form-control" required>
                    <option value="">Pilih Keterangan</option>
                    <option value="hadir">Hadir</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                </select>
                <small class="text-muted">Pilih alasan kehadiran hari ini.</small>
            </div>

            <div class="text-center mt-4">
                <?php if($bolehMasuk): ?>
                <button type="button" class="btn btn-success btn-absen btn-masuk mr-3" onclick="submitAbsen('masuk')">
                    <i class="fas fa-sign-in-alt mr-1"></i> Absen Masuk
                </button>
                <?php endif; ?>
                <?php if($bolehPulang): ?>
                <button type="button" class="btn btn-danger btn-absen btn-pulang" onclick="submitAbsen('pulang')">
                    <i class="fas fa-sign-out-alt mr-1"></i> Absen Pulang
                </button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>
<?php else: ?>
<div class="alert alert-info mt-3">
    ✅ Kamu sudah absen hari ini.
</div>
<?php endif; ?>

<div id="toastContainer"></div>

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

// ===== Toast Function =====
function showToast(message, type='success') {
    const colors = { 'success': '#28a745', 'error': '#dc3545', 'info': '#17a2b8' };
    const icon = { 'success': '✅', 'error': '❌', 'info': '⚠️' };
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    toast.classList.add('toast-custom','show');
    toast.style.background = colors[type] || '#007bff';
    toast.innerHTML = icon[type] + ' ' + message;
    container.appendChild(toast);
    setTimeout(()=>{ toast.remove(); }, 4000);
}

// ===== Submit Absen =====
function submitAbsen(type) {
    const ket = document.getElementById('keterangan');
    const tipeInput = document.getElementById('tipe_absen');

    if(ket.value === "") {
        showToast("Silakan pilih keterangan terlebih dahulu!", "error");
        ket.focus();
        return;
    }

    tipeInput.value = type;

    let pesan = type === "masuk"
        ? "Yakin ingin melakukan ABSEN MASUK sekarang?"
        : "Yakin ingin melakukan ABSEN PULANG sekarang?";

    if(confirm(pesan)) {
        document.getElementById('formAbsen').submit();
    }
}

// ===== Tampilkan Notifikasi dari PHP =====
<?php if($pesan_sukses): ?> showToast("<?= addslashes($pesan_sukses); ?>","success"); <?php endif; ?>
<?php if($pesan_error): ?> showToast("<?= addslashes($pesan_error); ?>","error"); <?php endif; ?>
<?php if($pesan_info): ?> showToast("<?= addslashes($pesan_info); ?>","info"); <?php endif; ?>
</script>
