<?php
// =======================================
// File: views/otentikasisiswa/proseslogin.php
// =======================================

// WAJIB: Tidak boleh ada HTML atau echo di file ini

require_once __DIR__ . '/../../includes/path.php';
require_once INCLUDES_PATH . 'koneksi.php';
require_once INCLUDES_PATH . 'fungsivalidasi.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . BASE_URL . "?hal=login_siswa");
    exit;
}

$nis = sanitize_input($_POST['nis'] ?? '');

if (empty($nis)) {
    $_SESSION['error'] = "NIS wajib diisi!";
    header("Location: " . BASE_URL . "?hal=login_siswa");
    exit;
}

$stmt = $koneksi->prepare("
    SELECT 
        siswa.idsiswa, 
        siswa.namasiswa, 
        siswa.nis, 
        siswa.status,
        kelas.namakelas
    FROM siswa
    JOIN kelas ON siswa.idkelas = kelas.idkelas
    WHERE siswa.nis = ?
    LIMIT 1
");

if (!$stmt) {
    $_SESSION['error'] = "Terjadi error pada database!";
    header("Location: " . BASE_URL . "?hal=login_siswa");
    exit;
}

$stmt->bind_param("s", $nis);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    $_SESSION['error'] = "NIS tidak ditemukan!";
    header("Location: " . BASE_URL . "?hal=login_siswa");
    exit;
}

$data = $res->fetch_assoc();
$stmt->close();

// =======================================
// Cek status akun siswa
// =======================================
if ($data['status'] !== 'disetujui') {
    $pesan = ($data['status'] === 'pending')
        ? "Akun Anda masih pending, tunggu persetujuan admin"
        : "Akun Anda ditolak admin";

    // Simpan pesan ke session agar bisa ditampilkan di form login_siswa
    $_SESSION['error'] = $pesan;

    header("Location: " . BASE_URL . "?hal=login_siswa");
    exit;
}

// SET SESSION (hanya jika status disetujui)
$_SESSION['role']          = 'siswa';
$_SESSION['idsiswa']       = $data['idsiswa'];
$_SESSION['namasiswa']     = $data['namasiswa'];
$_SESSION['kelas']         = $data['namakelas'];
$_SESSION['nis']           = $data['nis'];
$_SESSION['is_logged_in']  = true;

// Redirect ke dashboard
header("Location: " . BASE_URL . "?hal=dashboard");
exit;
