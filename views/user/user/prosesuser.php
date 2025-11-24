<?php
// ===============================================
// File: views/user/user/prosesuser.php
// Deskripsi: Tambah, Edit, Hapus User
// ===============================================

require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

// PATH UTAMA UNTUK REDIRECT (Naik 3 level ke APLIKASIIKHBAR2/dashboard.php)
$redirect_url = "../../../dashboard.php?hal=user/daftaruser";

// PATH UNTUK FOLDER UPLOAD (Naik 3 level ke APLIKASIIKHBAR2/uploads/user/)
$folderUpload = dirname(__DIR__, 3) . "/uploads/user/"; 

// Cek dan buat folder upload jika belum ada
if (!is_dir($folderUpload)) {
    mkdir($folderUpload, 0777, true); 
}

// =========================
// FUNGSI UPLOAD FOTO
// =========================
function uploadFoto($file, $folder)
{
    // Cek error atau jika tidak ada file yang diupload (error code 4)
    if ($file['error'] !== 0) {
        if ($file['error'] !== 4) {
            // Log error selain UPLOAD_ERR_NO_FILE
            error_log("Upload error: " . $file['error']); 
        }
        return null;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Pastikan ekstensi yang diizinkan
    $allowed_ext = ['jpg', 'jpeg', 'png'];
    if (!in_array($ext, $allowed_ext)) {
        error_log("Invalid file extension: " . $ext);
        return null; 
    }

    $namaBaru = time() . "_" . rand(1000, 9999) . "." . $ext;
    $pathBaru = $folder . $namaBaru;

    if (move_uploaded_file($file['tmp_name'], $pathBaru)) {
        return $namaBaru; // Hanya kembalikan nama file untuk disimpan di DB
    } else {
        error_log("Failed to move uploaded file to: " . $pathBaru);
        return null;
    }
}

// =========================
// TAMBAH USER
// =========================
if (isset($_POST['aksi']) && $_POST['aksi'] == "tambah") {
    $namauser  = mysqli_real_escape_string($koneksi, $_POST['namauser']);
    $nohp      = mysqli_real_escape_string($koneksi, $_POST['nohp']);
    $username  = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role      = mysqli_real_escape_string($koneksi, $_POST['role']);

    // UPLOAD FOTO (Meneruskan path folderUpload yang ABSOLUT)
    $foto = uploadFoto($_FILES['fotouser'], $folderUpload);
    if (!$foto) $foto = "default.png"; // Jika upload gagal/kosong, gunakan default

    $sql = "INSERT INTO user (namauser, nohp, username, password, role, fotouser)
            VALUES ('$namauser', '$nohp', '$username', '$password', '$role', '$foto')";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: " . $redirect_url . "&pesan=berhasil");
    } else {
        header("Location: " . $redirect_url . "&pesan=gagal&error=" . urlencode(mysqli_error($koneksi)));
    }
    exit;
}

// =========================
// EDIT USER
// =========================
if (isset($_POST['aksi']) && $_POST['aksi'] == "edit") {
    $id        = intval($_POST['iduser']);
    $namauser  = mysqli_real_escape_string($koneksi, $_POST['namauser']);
    $nohp      = mysqli_real_escape_string($koneksi, $_POST['nohp']);
    $username  = mysqli_real_escape_string($koneksi, $_POST['username']);
    $role      = mysqli_real_escape_string($koneksi, $_POST['role']);

    // Ambil data lama (foto lama)
    $lama = mysqli_query($koneksi, "SELECT fotouser FROM user WHERE iduser=$id");
    $d = mysqli_fetch_assoc($lama);
    $fotoLama = $d['fotouser'];
    $fotoBaru = $fotoLama;

    // Foto baru diupload?
    if ($_FILES['fotouser']['error'] === 0) {
        $fotoUploadResult = uploadFoto($_FILES['fotouser'], $folderUpload);
        
        if ($fotoUploadResult) {
            // Hapus foto lama jika bukan default dan file ada di server
            if ($fotoLama != "default.png" && file_exists($folderUpload . $fotoLama)) {
                unlink($folderUpload . $fotoLama);
            }
            $fotoBaru = $fotoUploadResult;
        }
    } 

    // Password baru?
    $password = !empty($_POST['password']) ? ", password='" . password_hash($_POST['password'], PASSWORD_DEFAULT) . "'" : "";

    $sql = "UPDATE user SET 
              namauser='$namauser',
              nohp='$nohp',
              username='$username',
              role='$role',
              fotouser='$fotoBaru'
              $password
            WHERE iduser=$id";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: " . $redirect_url . "&pesan=update");
    } else {
        header("Location: " . $redirect_url . "&pesan=gagal&error=" . urlencode(mysqli_error($koneksi)));
    }
    exit;
}

// =========================
// HAPUS USER
// =========================
if (isset($_GET['aksi']) && $_GET['aksi'] == "hapus") {
    $id = intval($_GET['id']);

    // Hapus foto jika bukan default
    $getFoto = mysqli_query($koneksi, "SELECT fotouser FROM user WHERE iduser=$id");
    $d = mysqli_fetch_assoc($getFoto);

    if ($d && $d['fotouser'] != "default.png" && file_exists($folderUpload . $d['fotouser'])) {
        unlink($folderUpload . $d['fotouser']);
    }

    if (mysqli_query($koneksi, "DELETE FROM user WHERE iduser=$id")) {
        header("Location: " . $redirect_url . "&pesan=hapus");
    } else {
        header("Location: " . $redirect_url . "&pesan=gagal&error=" . urlencode(mysqli_error($koneksi)));
    }
    exit;
}
?>
