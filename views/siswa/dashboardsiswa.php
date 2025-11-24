<?php
// =======================================
// File: views/siswa/dashboardsiswa.php
// =======================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nis       = $_SESSION['nis']       ?? '-';
$namaSiswa = $_SESSION['namasiswa'] ?? 'Siswa';
$kelas     = $_SESSION['kelas']     ?? '-';
$idsiswa   = $_SESSION['idsiswa']   ?? 0;

// Zona waktu
date_default_timezone_set('Asia/Jakarta');
$tanggalSekarangFull = date('l, d F Y');
$tanggal             = date('Y-m-d');

// Ambil pesan notifikasi dari session
$pesan_sukses = $_SESSION['pesan_sukses'] ?? '';
$pesan_error  = $_SESSION['pesan_error']  ?? '';
$pesan_info   = $_SESSION['pesan_info']   ?? '';

// Hapus pesan setelah dibaca
unset($_SESSION['pesan_sukses'], $_SESSION['pesan_error'], $_SESSION['pesan_info']);

require_once dirname(__DIR__, 2) . '/includes/koneksi.php';

// ==========================
// Ambil absen hari ini
// ==========================
$stmt = $koneksi->prepare("SELECT * FROM absen WHERE idsiswa = ? AND tanggal = ?");
$stmt->bind_param("is", $idsiswa, $tanggal);
$stmt->execute();
$dataAbsen = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Tentukan kondisi form
$bolehMasuk        = !$dataAbsen; // belum ada record absen hari ini
$bolehPulang       = $dataAbsen && empty($dataAbsen['jamkeluar']) && strtolower($dataAbsen['keterangan']) === 'hadir';
$formAbsenVisible  = $bolehMasuk || $bolehPulang;
?>
<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h1 class="mb-1">Dashboard Siswa</h1>
                <small class="text-muted">
                    <?= htmlspecialchars($tanggalSekarangFull); ?> (WIB)
                </small>
            </div>
            <div id="liveClock" class="live-clock">--:--:--</div>
        </div>
    </section>

    <!-- ISI UTAMA -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">

                <!-- Kartu Sapaan + Status -->
                <div class="col-lg-4 col-md-12 mb-3">
                    <div class="card card-welcome">
                        <div class="card-body">
                            <h4 class="mb-2">
                                Selamat datang, <?= htmlspecialchars($namaSiswa); ?> 👋
                            </h4>
                            <p class="mb-1">
                                <strong>NIS :</strong> <?= htmlspecialchars($nis); ?><br>
                                <strong>Kelas :</strong> <?= htmlspecialchars($kelas); ?>
                            </p>
                            <p class="text-muted mb-0">
                                Gunakan form absen di samping untuk melakukan absen
                                masuk/pulang.
                            </p>
                        </div>
                    </div>

                    <!-- Status Absen Hari Ini -->
                    <div class="card card-status">
                        <div class="card-body">
                            <h6 class="mb-2">
                                <i class="fas fa-calendar-check mr-1"></i>Status Absen Hari Ini
                            </h6>
                            <?php if (!$dataAbsen): ?>
                                <p class="mb-0 text-warning">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    Belum ada absen hari ini.
                                </p>
                            <?php else: ?>
                                <p class="mb-1">
                                    <strong>Keterangan:</strong>
                                    <?= htmlspecialchars(ucfirst($dataAbsen['keterangan'])); ?>
                                </p>
                                <p class="mb-1">
                                    <strong>Jam Masuk:</strong>
                                    <?= htmlspecialchars($dataAbsen['jammasuk'] ?? '-'); ?>
                                </p>
                                <p class="mb-0">
                                    <strong>Jam Pulang:</strong>
                                    <?= htmlspecialchars($dataAbsen['jamkeluar'] ?: '-'); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Kartu Form Absen -->
                <div class="col-lg-8 col-md-12 mb-3">
                    <?php if ($formAbsenVisible): ?>
                        <div class="card card-absen">
                            <div class="absen-header d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="absen-title mb-0">
                                        <i class="fas fa-fingerprint mr-2"></i>Form Absen Siswa
                                    </h3>
                                    <small>Pastikan jam dan keterangan sudah benar sebelum submit.</small>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-7">
                                        <p class="mb-1">
                                            <span class="info-label">Nama:</span>
                                            <strong><?= htmlspecialchars($namaSiswa); ?></strong>
                                        </p>
                                        <p class="mb-1">
                                            <span class="info-label">NIS:</span>
                                            <strong><?= htmlspecialchars($nis); ?></strong>
                                        </p>
                                        <p class="mb-1">
                                            <span class="info-label">Kelas:</span>
                                            <strong><?= htmlspecialchars($kelas); ?></strong>
                                        </p>
                                        <p class="mb-1">
                                            <span class="info-label">Tanggal:</span>
                                            <strong><?= htmlspecialchars($tanggalSekarangFull); ?> (WIB)</strong>
                                        </p>
                                    </div>
                                    <div class="col-md-5 text-md-right text-center mt-3 mt-md-0">
                                        <span class="text-muted">Jam Sekarang</span>
                                        <div id="liveClock2" class="live-clock-big">--:--:--</div>
                                    </div>
                                </div>

                                <hr>

                                <!-- Arahkan ke router dashboard.php?hal=prosesabsen -->
                                <form id="formAbsen" action="dashboard.php?hal=prosesabsen" method="POST">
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
                                        <small class="text-muted">
                                            Pilih alasan kehadiran hari ini.
                                        </small>
                                    </div>

                                    <div class="text-center mt-4">
                                        <?php if ($bolehMasuk): ?>
                                            <button type="button"
                                                    class="btn btn-success btn-absen btn-masuk mr-3"
                                                    onclick="submitAbsen('masuk')">
                                                <i class="fas fa-sign-in-alt mr-1"></i> Absen Masuk
                                            </button>
                                        <?php endif; ?>

                                        <?php if ($bolehPulang): ?>
                                            <button type="button"
                                                    class="btn btn-danger btn-absen btn-pulang"
                                                    onclick="submitAbsen('pulang')">
                                                <i class="fas fa-sign-out-alt mr-1"></i> Absen Pulang
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="card card-absen">
                            <div class="card-body text-center">
                                <h5 class="mb-2">✅ Kamu sudah absen lengkap hari ini.</h5>
                                <p class="text-muted mb-0">
                                    Terima kasih sudah melakukan absen.
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>
</div>

<!-- CSS (khusus halaman ini) -->
<style>
.content-wrapper { padding-bottom: 40px; }
.live-clock { font-size: 1.3rem; font-weight: 600; }
.live-clock-big { font-size: 1.8rem; font-weight: 700; letter-spacing: 1px; }

.card-welcome {
    border-radius: 14px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
    border-left: 4px solid #007bff;
}
.card-status {
    border-radius: 14px;
    margin-top: 15px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}
.card-absen {
    border-radius: 16px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
    overflow: hidden;
}
.absen-header {
    background: linear-gradient(45deg,#007bff,#0056b3);
    color: #fff;
    padding: 16px 20px;
}
.absen-title { font-size: 1.4rem; font-weight: 600; }
.info-label { color: #6c757d; font-weight: 500; }

.btn-absen {
    min-width: 160px;
    font-size: 1.05rem;
    font-weight: 600;
    padding: 10px 18px;
    border-radius: 8px;
    transition: 0.2s;
}
.btn-masuk  { background:#28a745; border-color:#28a745; }
.btn-masuk:hover  { background:#1f8a38; border-color:#1f8a38; }
.btn-pulang { background:#dc3545; border-color:#dc3545; }
.btn-pulang:hover { background:#c82333; border-color:#c82333; }
</style>

<!-- JS -->
<script>
// ===== Jam Real Time =====
function updateClockAll() {
    const now = new Date();
    const h = String(now.getHours()).padStart(2,'0');
    const m = String(now.getMinutes()).padStart(2,'0');
    const s = String(now.getSeconds()).padStart(2,'0');
    const text = h + ':' + m + ':' + s;

    const el1 = document.getElementById('liveClock');
    const el2 = document.getElementById('liveClock2');
    if (el1) el1.textContent = text;
    if (el2) el2.textContent = text;
}
setInterval(updateClockAll, 1000);
updateClockAll();

// ===== Toast Sederhana (bisa diganti toast AdminLTE) =====
function showToast(message, type='success') {
    console.log(`[TOAST ${type.toUpperCase()}] ${message}`);
}

// ===== Submit Absen =====
function submitAbsen(type) {
    const ket       = document.getElementById('keterangan');
    const tipeInput = document.getElementById('tipe_absen');

    if (!ket || ket.value === "") {
        showToast("Silakan pilih keterangan terlebih dahulu!", "error");
        if (ket) ket.focus();
        return;
    }

    tipeInput.value = type;

    const pesan = (type === "masuk")
        ? "Yakin ingin melakukan ABSEN MASUK sekarang?"
        : "Yakin ingin melakukan ABSEN PULANG sekarang?";

    if (confirm(pesan)) {
        document.getElementById('formAbsen').submit();
    }
}

// ===== Tampilkan notifikasi dari PHP (session) =====
<?php if ($pesan_sukses): ?>
    showToast("<?= addslashes($pesan_sukses); ?>","success");
<?php endif; ?>
<?php if ($pesan_error): ?>
    showToast("<?= addslashes($pesan_error); ?>","error");
<?php endif; ?>
<?php if ($pesan_info): ?>
    showToast("<?= addslashes($pesan_info); ?>","info");
<?php endif; ?>
</script>
