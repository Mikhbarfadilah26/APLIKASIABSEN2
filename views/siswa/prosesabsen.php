<?php
// =======================================
// File: views/siswa/prosesabsen.php
// =======================================
// PASTIKAN TIDAK ADA SPASI / ENTER sebelum tag ini!

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once dirname(__DIR__, 2) . '/includes/path.php';
require_once INCLUDES_PATH . 'konfig.php';
require_once INCLUDES_PATH . 'koneksi.php';

$mysqli = $koneksi;

// ==========================
// Helper redirect
// ==========================
function redirectWithMessage($url, $type, $message) {
    $_SESSION["pesan_$type"] = $message;
    header("Location: " . BASE_URL . $url);
    exit;
}

// ==========================
// Cek role & method
// ==========================
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    redirectWithMessage("index.php?hal=home", 'error', "❌ Akses ditolak.");
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "❌ Akses tidak sah (Metode GET ditolak).");
}

// ==========================
// Cek koneksi
// ==========================
if (!$mysqli) {
    redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "Kesalahan koneksi database.");
}

// ==========================
// Ambil input & validasi
// ==========================
$nis        = trim($_POST['nis'] ?? '');
$tipe_absen = strtolower(trim($_POST['tipe_absen'] ?? '')); // masuk/pulang
$keterangan = strtolower(trim($_POST['keterangan'] ?? ''));

$validKeterangan = ['hadir', 'izin', 'sakit'];
$validTipeAbsen  = ['masuk', 'pulang'];

if ($nis === '' || $tipe_absen === '' || $keterangan === '') {
    redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "Data absen tidak lengkap.");
}
if (!in_array($keterangan, $validKeterangan, true)) {
    redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "Keterangan kehadiran tidak valid.");
}
if (!in_array($tipe_absen, $validTipeAbsen, true)) {
    redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "Tipe absen tidak valid.");
}

// NIS harus sama dengan session
if ($nis !== ($_SESSION['nis'] ?? '')) {
    redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "NIS tidak sesuai dengan akun yang login.");
}

// ==========================
// Waktu saat ini
// ==========================
date_default_timezone_set('Asia/Jakarta');
$tanggal           = date('Y-m-d');
$jamSekarang       = date('H:i:s');
$waktuAbsenLengkap = $tanggal . ' ' . $jamSekarang;

// ==========================
// Ambil idsiswa dari session
// ==========================
$idsiswa = (int)($_SESSION['idsiswa'] ?? 0);
if ($idsiswa <= 0) {
    redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "ID Siswa tidak ditemukan di sesi.");
}

// ==========================
// Ambil id_status
// ==========================
$stmt = $mysqli->prepare("SELECT id_status FROM status_absen WHERE LOWER(nama_status) = ?");
$stmt->bind_param("s", $keterangan);
$stmt->execute();
$dataStatus = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$dataStatus) {
    redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "Status absen '$keterangan' belum diatur.");
}
$id_status = (int)$dataStatus['id_status'];
$id_pola   = 8; // default pola normal

// ==========================
// Ambil absen hari ini (tanpa kolom idkehadiran!)
// ==========================
$stmt = $mysqli->prepare("
    SELECT idabsen, jammasuk, jamkeluar, keterangan 
    FROM absen 
    WHERE idsiswa = ? AND tanggal = ?
");
$stmt->bind_param("is", $idsiswa, $tanggal);
$stmt->execute();
$dataAbsen = $stmt->get_result()->fetch_assoc();
$stmt->close();

// ==========================
// Fungsi catat kehadiran (tabel kehadiran)
// ==========================
function catatKehadiran(mysqli $mysqli, int $idsiswa, int $id_status, string $tanggal) {
    $stmt = $mysqli->prepare("
        INSERT INTO kehadiran (idsiswa, id_status, tanggal)
        VALUES (?, ?, ?)
    ");
    $stmt->bind_param("iis", $idsiswa, $id_status, $tanggal);
    if ($stmt->execute()) {
        $inserted_id = $mysqli->insert_id;
        $stmt->close();
        return $inserted_id;
    }
    $stmt->close();
    return false;
}

// ==========================
// Fungsi catat detil kehadiran
// ==========================
function catatDetilKehadiran(
    mysqli $mysqli,
    int $idabsen,
    string $waktuabsen,
    int $idkehadiran,
    ?string $fotopath = null,
    ?string $device = null
) {
    $stmt = $mysqli->prepare("
        INSERT INTO detilkehadiran (idabsen, idkehadiran, waktuabsen, fotopath, device)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("iisss", $idabsen, $idkehadiran, $waktuabsen, $fotopath, $device);
    $stmt->execute();
    $stmt->close();
}

// ==========================
// LOGIKA ABSEN
// ==========================

// ---------- Izin / Sakit ----------
if ($keterangan === 'izin' || $keterangan === 'sakit') {

    // Izin/Sakit hanya boleh absen masuk sekali
    if ($tipe_absen !== 'masuk') {
        redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "Absen Izin/Sakit hanya perlu Absen Masuk.");
    }

    if ($dataAbsen) {
        redirectWithMessage(
            "dashboard.php?hal=dashboardsiswa",
            'info',
            "Absen hari ini sudah tercatat sebagai " . ucfirst($dataAbsen['keterangan']) . "."
        );
    }

    // Insert kehadiran
    $idkehadiran = catatKehadiran($mysqli, $idsiswa, $id_status, $tanggal);
    if ($idkehadiran === false) {
        redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "❌ Gagal mencatat kehadiran (izin/sakit).");
    }

    // Insert absen
    $ketText = ucfirst($keterangan);
    $stmt = $mysqli->prepare("
        INSERT INTO absen (idsiswa, tanggal, jammasuk, jamkeluar, id_status, id_pola, keterangan) 
        VALUES (?, ?, ?, NULL, ?, ?, ?)
    ");
    $stmt->bind_param("issiis", $idsiswa, $tanggal, $jamSekarang, $id_status, $id_pola, $ketText);
    if ($stmt->execute()) {
        $idabsen = $mysqli->insert_id;
        $stmt->close();

        // Detil kehadiran
        catatDetilKehadiran($mysqli, $idabsen, $waktuAbsenLengkap, $idkehadiran);

        redirectWithMessage(
            "dashboard.php?hal=dashboardsiswa",
            'sukses',
            "✅ Absen $keterangan berhasil dicatat."
        );
    } else {
        $stmt->close();
        redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "❌ Gagal mencatat absen $keterangan.");
    }
}

// ---------- Hadir ----------
if ($keterangan === 'hadir') {

    // ---- MASUK ----
    if ($tipe_absen === 'masuk') {

        if ($dataAbsen && strtolower($dataAbsen['keterangan']) !== 'hadir') {
            redirectWithMessage(
                "dashboard.php?hal=dashboardsiswa",
                'info',
                "Kamu sudah tercatat sebagai " . ucfirst($dataAbsen['keterangan']) . " hari ini. Tidak bisa absen Hadir."
            );
        }

        if ($dataAbsen && !empty($dataAbsen['jammasuk'])) {
            redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'info', "Kamu sudah absen MASUK hari ini.");
        }

        // Insert kehadiran
        $idkehadiran = catatKehadiran($mysqli, $idsiswa, $id_status, $tanggal);
        if ($idkehadiran === false) {
            redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "❌ Gagal mencatat kehadiran (hadir masuk).");
        }

        // Insert absen
        $stmt = $mysqli->prepare("
            INSERT INTO absen (idsiswa, tanggal, jammasuk, jamkeluar, id_status, id_pola, keterangan)
            VALUES (?, ?, ?, NULL, ?, ?, 'Hadir')
        ");
        $stmt->bind_param("issii", $idsiswa, $tanggal, $jamSekarang, $id_status, $id_pola);
        if ($stmt->execute()) {
            $idabsen_baru = $mysqli->insert_id;
            $stmt->close();

            catatDetilKehadiran($mysqli, $idabsen_baru, $waktuAbsenLengkap, $idkehadiran);

            redirectWithMessage(
                "dashboard.php?hal=dashboardsiswa",
                'sukses',
                "✅ Absen MASUK berhasil dicatat."
            );
        } else {
            $stmt->close();
            redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "❌ Gagal mencatat absen masuk.");
        }
    }

    // ---- PULANG ----
    if ($tipe_absen === 'pulang') {

        if (
            !$dataAbsen ||
            empty($dataAbsen['jammasuk']) ||
            strtolower($dataAbsen['keterangan']) !== 'hadir'
        ) {
            redirectWithMessage(
                "dashboard.php?hal=dashboardsiswa",
                'error',
                "❌ Kamu belum absen MASUK hari ini atau status bukan Hadir."
            );
        }

        if (!empty($dataAbsen['jamkeluar'])) {
            redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'info', "Absen hari ini sudah lengkap.");
        }

        $idabsen = (int)$dataAbsen['idabsen'];

        // Karena tabel absen tidak punya idkehadiran, kita buat record kehadiran PULANG baru
        $idkehadiran = catatKehadiran($mysqli, $idsiswa, $id_status, $tanggal);
        if ($idkehadiran === false) {
            redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "❌ Gagal mencatat kehadiran (hadir pulang).");
        }

        // Update jamkeluar di absen
        $stmt = $mysqli->prepare("
            UPDATE absen
            SET jamkeluar = ?, keterangan = 'Hadir', id_status = ?
            WHERE idabsen = ?
        ");
        $stmt->bind_param("sii", $jamSekarang, $id_status, $idabsen);
        $stmt->execute();
        $stmt->close();

        // Detil kehadiran
        catatDetilKehadiran($mysqli, $idabsen, $waktuAbsenLengkap, $idkehadiran);

        redirectWithMessage(
            "dashboard.php?hal=dashboardsiswa",
            'sukses',
            "✅ Absen PULANG berhasil dicatat. Kamu dinyatakan HADIR."
        );
    }
}

// Jika sampai sini berarti kombinasi tidak tertangani
redirectWithMessage("dashboard.php?hal=dashboardsiswa", 'error', "❌ Proses Absen Gagal: Kesalahan logis.");
