<?php
// ===============================================
// File: views/user/siswa/prosessiswa.php
// Deskripsi: Logic CRUD Siswa
// ===============================================

require_once dirname(__DIR__,3) . "/includes/koneksi.php";

if(session_status()===PHP_SESSION_NONE){
    session_start();
}

$folderUpload = dirname(__DIR__,3) . "/uploads/siswa/";
$redirect_daftarsiswa = "../../../dashboard.php?hal=siswa/daftarsiswa";

// Fungsi upload foto
function uploadFotoSiswa($file,$folderUpload){
    if(!isset($file['name']) || $file['error']!==UPLOAD_ERR_OK) return "default.png";

    $namaFile = time().'_'.basename($file['name']);
    $tmp = $file['tmp_name'];
    $tujuan = $folderUpload.$namaFile;

    if(!file_exists($folderUpload)) @mkdir($folderUpload,0777,true);
    if(move_uploaded_file($tmp,$tujuan)) return $namaFile;
    return "default.png";
}

// ---------------- TAMBAH ----------------
if(isset($_POST['aksi']) && $_POST['aksi']==="tambah"){

    $idkelas = intval($_POST['idkelas']);
    $NIS = mysqli_real_escape_string($koneksi,$_POST['NIS']);
    $namasiswa = mysqli_real_escape_string($koneksi,$_POST['namasiswa']);
    $username = mysqli_real_escape_string($koneksi,$_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $foto = uploadFotoSiswa($_FILES['fotosiswa'],$folderUpload);

    $sql = "INSERT INTO siswa (idkelas,NIS,namasiswa,password,fotosiswa,username)
            VALUES ($idkelas,'$NIS','$namasiswa','$password','$foto','$username')";

    if(mysqli_query($koneksi,$sql)){
        header("Location: {$redirect_daftarsiswa}&pesan=tambah-ok");
    }else{
        header("Location: {$redirect_daftarsiswa}&pesan=invalid");
    }
    exit;
}

// ---------------- HAPUS ----------------
if(isset($_GET['aksi']) && $_GET['aksi']==="hapus"){
    $id = intval($_GET['id']);
    $q = mysqli_query($koneksi,"SELECT fotosiswa FROM siswa WHERE idsiswa=$id");
    $d = mysqli_fetch_assoc($q);

    if($d && $d['fotosiswa']!="default.png" && file_exists($folderUpload.$d['fotosiswa'])){
        @unlink($folderUpload.$d['fotosiswa']);
    }

    if(mysqli_query($koneksi,"DELETE FROM siswa WHERE idsiswa=$id")){
        header("Location: {$redirect_daftarsiswa}&pesan=hapus-ok");
    }else{
        header("Location: {$redirect_daftarsiswa}&pesan=invalid");
    }
    exit;
}

// ---------------- EDIT ----------------
if(isset($_POST['aksi']) && $_POST['aksi']==="edit"){

    $id = intval($_POST['idsiswa']);
    $idkelas = intval($_POST['idkelas']);
    $NIS = mysqli_real_escape_string($koneksi,$_POST['NIS']);
    $namasiswa = mysqli_real_escape_string($koneksi,$_POST['namasiswa']);
    $username = mysqli_real_escape_string($koneksi,$_POST['username']);

    $sql_pass = "";
    if(!empty($_POST['password'])){
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql_pass = ", password='$password'";
    }

    // Upload foto baru jika ada
    if($_FILES['fotosiswa']['error']===UPLOAD_ERR_OK){
        $lama = mysqli_query($koneksi,"SELECT fotosiswa FROM siswa WHERE idsiswa=$id");
        $l = mysqli_fetch_assoc($lama);
        if($l && $l['fotosiswa']!="default.png" && file_exists($folderUpload.$l['fotosiswa'])){
            @unlink($folderUpload.$l['fotosiswa']);
        }
        $fotoBaru = uploadFotoSiswa($_FILES['fotosiswa'],$folderUpload);
        $sql_foto = ", fotosiswa='$fotoBaru'";
    } else {
        $sql_foto = "";
    }

    $sql = "UPDATE siswa SET idkelas=$idkelas, NIS='$NIS', namasiswa='$namasiswa', username='$username' $sql_pass $sql_foto WHERE idsiswa=$id";

    if(mysqli_query($koneksi,$sql)){
        header("Location: {$redirect_daftarsiswa}&pesan=edit-ok");
    }else{
        header("Location: ../../../dashboard.php?hal=siswa/editsiswa&id=$id&pesan=invalid");
    }
    exit;
}
