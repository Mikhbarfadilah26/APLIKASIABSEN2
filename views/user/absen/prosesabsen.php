<?php
require_once dirname(__DIR__,3)."/includes/koneksi.php";
if(session_status()===PHP_SESSION_NONE) session_start();

$folderUpload = dirname(__DIR__,3)."/uploads/absen/";
$redirect = "../../../dashboard.php?hal=absen/daftarabsen";

function uploadBukti($file, $folder){
    if(!isset($file['name']) || $file['error']!==UPLOAD_ERR_OK) return '';
    $nama = time().'_'.basename($file['name']);
    if(!file_exists($folder)) @mkdir($folder,0777,true);
    if(move_uploaded_file($file['tmp_name'],$folder.$nama)) return $nama;
    return '';
}

// TAMBAH
if(isset($_POST['aksi']) && $_POST['aksi']=='tambah'){
    $idsiswa = intval($_POST['idsiswa']);
    $tanggal = $_POST['tanggal'];
    $jammasuk = $_POST['jammasuk'];
    $jamkeluar = $_POST['jamkeluar'];
    $id_status = intval($_POST['id_status']);
    $id_pola = intval($_POST['id_pola']);
    $keterangan = mysqli_real_escape_string($koneksi,$_POST['keterangan']);
    $file = uploadBukti($_FILES['file_bukti'],$folderUpload);

    $sql = "INSERT INTO absen (idsiswa,tanggal,jammasuk,jamkeluar,id_status,id_pola,keterangan,file_bukti)
            VALUES ($idsiswa,'$tanggal','$jammasuk','$jamkeluar',$id_status,$id_pola,'$keterangan','$file')";
    if(mysqli_query($koneksi,$sql)) header("Location: $redirect&pesan=tambah-ok");
    else header("Location: $redirect&pesan=error");
    exit;
}

// HAPUS
if(isset($_GET['aksi']) && $_GET['aksi']=='hapus'){
    $id = intval($_GET['id']);
    $q = mysqli_query($koneksi,"SELECT file_bukti FROM absen WHERE idabsen=$id");
    $d = mysqli_fetch_assoc($q);
    if($d && $d['file_bukti']!='' && file_exists($folderUpload.$d['file_bukti'])) @unlink($folderUpload.$d['file_bukti']);
    mysqli_query($koneksi,"DELETE FROM absen WHERE idabsen=$id");
    header("Location: $redirect&pesan=hapus-ok");
    exit;
}

// EDIT
if(isset($_POST['aksi']) && $_POST['aksi']=='edit'){
    $id = intval($_POST['idabsen']);
    $idsiswa = intval($_POST['idsiswa']);
    $tanggal = $_POST['tanggal'];
    $jammasuk = $_POST['jammasuk'];
    $jamkeluar = $_POST['jamkeluar'];
    $id_status = intval($_POST['id_status']);
    $id_pola = intval($_POST['id_pola']);
    $keterangan = mysqli_real_escape_string($koneksi,$_POST['keterangan']);

    $file = '';
    if($_FILES['file_bukti']['error']===UPLOAD_ERR_OK){
        $q = mysqli_query($koneksi,"SELECT file_bukti FROM absen WHERE idabsen=$id");
        $d = mysqli_fetch_assoc($q);
        if($d && $d['file_bukti']!='' && file_exists($folderUpload.$d['file_bukti'])) @unlink($folderUpload.$d['file_bukti']);
        $file = uploadBukti($_FILES['file_bukti'],$folderUpload);
        $sql = "UPDATE absen SET idsiswa=$idsiswa,tanggal='$tanggal',jammasuk='$jammasuk',
                jamkeluar='$jamkeluar',id_status=$id_status,id_pola=$id_pola,
                keterangan='$keterangan',file_bukti='$file' WHERE idabsen=$id";
    } else {
        $sql = "UPDATE absen SET idsiswa=$idsiswa,tanggal='$tanggal',jammasuk='$jammasuk',
                jamkeluar='$jamkeluar',id_status=$id_status,id_pola=$id_pola,
                keterangan='$keterangan' WHERE idabsen=$id";
    }
    if(mysqli_query($koneksi,$sql)) header("Location: $redirect&pesan=edit-ok");
    else header("Location: $redirect&pesan=error");
    exit;
}
?>
