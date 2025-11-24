<?php
// =======================================
// File: views/siswa/prosesabsen.php
// =======================================

session_start();

require_once dirname(__DIR__, 2) . '/includes/path.php';
require_once INCLUDES_PATH . 'konfig.php';
require_once INCLUDES_PATH . 'koneksi.php';

$mysqli = $koneksi;

// ==========================
// Helper Function
// ==========================
function redirectWithMessage($url, $type, $message) {
    $_SESSION["pesan_$type"] = $message;
    header("Location: $url");
    exit;
}

// ==========================
// Cek koneksi
// ==========================
if (!$mysqli) {
    redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'error', "Kesalahan koneksi database.");
}

// ==========================
// Cek role siswa
// ==========================
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: " . BASE_URL . "?hal=home");
    exit;
}

// ==========================
// Ambil input
// ==========================
$nis        = trim($_POST['nis'] ?? '');
$tipe_absen = trim($_POST['tipe_absen'] ?? ''); // masuk/pulang
$keterangan = strtolower(trim($_POST['keterangan'] ?? ''));

if ($nis === '' || $tipe_absen === '' || $keterangan === '') {
    redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'error', "Data absen tidak lengkap.");
}

// ==========================
// Waktu saat ini
// ==========================
date_default_timezone_set('Asia/Jakarta');
$tanggal = date('Y-m-d');
$jamSekarang = date('H:i:s');
$waktuAbsenLengkap = $tanggal . ' ' . $jamSekarang;

// ==========================
// Ambil idsiswa
// ==========================
$stmt = $mysqli->prepare("SELECT idsiswa FROM siswa WHERE NIS = ?");
$stmt->bind_param("s", $nis);
$stmt->execute();
$dataSiswa = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$dataSiswa) {
    redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'error', "Data siswa tidak ditemukan.");
}

$idsiswa = (int)$dataSiswa['idsiswa'];

// ==========================
// Ambil id_status
// ==========================
$stmt = $mysqli->prepare("SELECT id_status FROM status_absen WHERE LOWER(nama_status)=?");
$stmt->bind_param("s", $keterangan);
$stmt->execute();
$dataStatus = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$dataStatus) {
    redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'error', "Status absen '$keterangan' belum diatur.");
}

$id_status = (int)$dataStatus['id_status'];

// ==========================
// Ambil absen hari ini
// ==========================
$stmt = $mysqli->prepare("SELECT * FROM absen WHERE idsiswa=? AND tanggal=?");
$stmt->bind_param("is", $idsiswa, $tanggal);
$stmt->execute();
$dataAbsen = $stmt->get_result()->fetch_assoc();
$stmt->close();

$id_pola = 8; // default pola normal

// ==========================
// Fungsi catat kehadiran
// ==========================
function catatKehadiran($mysqli, $idsiswa, $id_status, $tanggal) {
    $stmt = $mysqli->prepare("INSERT INTO kehadiran (idsiswa, id_status, tanggal) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $idsiswa, $id_status, $tanggal);
    $stmt->execute();
    $inserted_id = $mysqli->insert_id;
    $stmt->close();
    return $inserted_id;
}

// ==========================
// Fungsi catat detil absen
// ==========================
function catatDetilKehadiran($mysqli, $idabsen, $waktuabsen, $idkehadiran, $fotopath = null, $device = null) {
    $stmt = $mysqli->prepare("INSERT INTO detilkehadiran (idabsen, idkehadiran, waktuabsen, fotopath, device) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $idabsen, $idkehadiran, $waktuabsen, $fotopath, $device);
    $stmt->execute();
    $stmt->close();
}

// ==========================
// Logika Absen
// ==========================

// Izin / Sakit -> hanya absen masuk sekali
if ($keterangan === 'izin' || $keterangan === 'sakit') {
    if ($dataAbsen) {
        redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'info', "Absen hari ini sudah tercatat.");
    } else {
        $ketText = ucfirst($keterangan);
        $stmt = $mysqli->prepare("INSERT INTO absen (idsiswa, tanggal, jammasuk, jamkeluar, id_status, id_pola, keterangan) VALUES (?, ?, ?, NULL, ?, ?, ?)");
        $stmt->bind_param("issiis", $idsiswa, $tanggal, $jamSekarang, $id_status, $id_pola, $ketText);
        if ($stmt->execute()) {
            $idabsen = $mysqli->insert_id;
            $idkehadiran = catatKehadiran($mysqli, $idsiswa, $id_status, $tanggal);
            catatDetilKehadiran($mysqli, $idabsen, $waktuAbsenLengkap, $idkehadiran);
            redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'sukses', "✅ Absen $keterangan berhasil dicatat.");
        } else {
            redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'error', "❌ Gagal mencatat absen $keterangan.");
        }
        $stmt->close();
    }
}

// Hadir -> Masuk / Pulang
if ($keterangan === 'hadir') {
    $id_kehadiran_existing = $dataAbsen['idkehadiran'] ?? null;

    // MASUK
    if ($tipe_absen === 'masuk') {
        if ($dataAbsen && !empty($dataAbsen['jamkeluar'])) {
            redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'info', "Absen hari ini sudah lengkap.");
        } elseif ($dataAbsen && !empty($dataAbsen['jammasuk'])) {
            redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'info', "Kamu sudah absen MASUK hari ini.");
        } elseif ($dataAbsen) {
            // update jam masuk
            $idabsen = (int)$dataAbsen['idabsen'];
            $stmt = $mysqli->prepare("UPDATE absen SET jammasuk=?, id_pola=? WHERE idabsen=?");
            $stmt->bind_param("sii", $jamSekarang, $id_pola, $idabsen);
            $stmt->execute();
            if (!$id_kehadiran_existing) $id_kehadiran_existing = catatKehadiran($mysqli, $idsiswa, $id_status, $tanggal);
            catatDetilKehadiran($mysqli, $idabsen, $waktuAbsenLengkap, $id_kehadiran_existing);
            redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'sukses', "✅ Absen MASUK berhasil dicatat.");
            $stmt->close();
        } else {
            // insert absen baru
            $stmt = $mysqli->prepare("INSERT INTO absen (idsiswa, tanggal, jammasuk, id_status, id_pola, keterangan) VALUES (?, ?, ?, ?, ?, 'Hadir')");
            $stmt->bind_param("ssiii", $idsiswa, $tanggal, $jamSekarang, $id_status, $id_pola);
            $stmt->execute();
            $idabsen_baru = $mysqli->insert_id;
            $idkehadiran_baru = catatKehadiran($mysqli, $idsiswa, $id_status, $tanggal);
            catatDetilKehadiran($mysqli, $idabsen_baru, $waktuAbsenLengkap, $idkehadiran_baru);
            redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'sukses', "✅ Absen MASUK berhasil dicatat.");
            $stmt->close();
        }
    }

    // PULANG
    if ($tipe_absen === 'pulang') {
        if (!$dataAbsen || empty($dataAbsen['jammasuk'])) {
            redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'error', "❌ Kamu belum absen MASUK hari ini.");
        } elseif (!empty($dataAbsen['jamkeluar'])) {
            redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'info', "Absen hari ini sudah lengkap.");
        } else {
            $idabsen = (int)$dataAbsen['idabsen'];
            $idkehadiran = $id_kehadiran_existing ?? catatKehadiran($mysqli, $idsiswa, $id_status, $tanggal);

            // update absen pulang
            $stmt = $mysqli->prepare("UPDATE absen SET jamkeluar=?, keterangan='Hadir', id_status=? WHERE idabsen=?");
            $stmt->bind_param("sii", $jamSekarang, $id_status, $idabsen);
            $stmt->execute();

            // update kehadiran
            $stmt_upd = $mysqli->prepare("UPDATE kehadiran SET id_status=? WHERE idkehadiran=?");
            $stmt_upd->bind_param("ii", $id_status, $idkehadiran);
            $stmt_upd->execute();
            $stmt_upd->close();

            catatDetilKehadiran($mysqli, $idabsen, $waktuAbsenLengkap, $idkehadiran);
            redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'sukses', "✅ Absen PULANG berhasil dicatat. Kamu dinyatakan HADIR.");
            $stmt->close();
        }
    }
}

// fallback
redirectWithMessage(BASE_URL . "dashboard.php?hal=dashboardsiswa", 'error', "❌ Tipe absen tidak valid.");
