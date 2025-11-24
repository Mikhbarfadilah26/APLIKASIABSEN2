<?php
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

$aksi = $_REQUEST['aksi'] ?? '';

$redirect_url = "../../../dashboard.php?hal=polajadwal/daftarpolaJadwal";

if ($aksi === 'tambah') {

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pola']);
    $jamIn = mysqli_real_escape_string($koneksi, $_POST['jam_masuk_ideal']);
    $jamOut = mysqli_real_escape_string($koneksi, $_POST['jam_pulang_ideal']);

    $sql = "INSERT INTO polajadwal (nama_pola, jam_masuk_ideal, jam_pulang_ideal)
            VALUES ('$nama', '$jamIn', '$jamOut')";
            
    if (mysqli_query($koneksi, $sql)) {
        header("Location: $redirect_url&status=sukses");
    } else {
        header("Location: $redirect_url&status=gagal");
    }
    exit;
}

if ($aksi === 'edit') {

    $id = mysqli_real_escape_string($koneksi, $_POST['idpola']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pola']);
    $jamIn = mysqli_real_escape_string($koneksi, $_POST['jam_masuk_ideal']);
    $jamOut = mysqli_real_escape_string($koneksi, $_POST['jam_pulang_ideal']);

    $sql = "UPDATE polajadwal SET 
                nama_pola='$nama',
                jam_masuk_ideal='$jamIn',
                jam_pulang_ideal='$jamOut'
            WHERE idpola='$id'";
            
    if (mysqli_query($koneksi, $sql)) {
        header("Location: $redirect_url&status=sukses");
    } else {
        header("Location: $redirect_url&status=gagal");
    }
    exit;
}

if ($aksi === 'hapus') {

    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    $sql = "DELETE FROM polajadwal WHERE idpola='$id'";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: $redirect_url&status=sukses");
    } else {
        header("Location: $redirect_url&status=gagal");
    }
    exit;
}
?>
