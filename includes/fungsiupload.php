<?php
// ==============================================
// File: includes/fungsiupload.php
// ==============================================

function upload_file($file, $folder) {

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File tidak valid'];
    }

    if (!file_exists($folder)) {
        mkdir($folder, 0755, true);
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $allowed)) {
        return ['success' => false, 'message' => 'Format file tidak diizinkan'];
    }

    if ($file['size'] > 2000000) {
        return ['success' => false, 'message' => 'Ukuran file maksimal 2MB'];
    }

    $namaBaru = time() . "_" . rand(1000, 9999) . "." . $ext;
    $tujuan = $folder . $namaBaru;

    if (move_uploaded_file($file['tmp_name'], $tujuan)) {
        return ['success' => true, 'path' => $tujuan];
    }

    return ['success' => false, 'message' => 'Gagal upload file'];
}
