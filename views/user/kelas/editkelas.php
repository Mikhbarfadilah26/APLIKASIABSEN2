<?php
// ==============================================
// File: views/user/kelas/editkelas.php
// Deskripsi: Form Edit Kelas
// ==============================================

require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

if (!isset($_GET['id'])) {
    // Redirect menggunakan path yang benar (naik 3 level)
    header("Location: ../../../dashboard.php?hal=kelas/daftarkelas&pesan=invalid");
    exit;
}

$idkelas = intval($_GET['id']);

// Ambil data kelas
$sql = "SELECT * FROM kelas WHERE idkelas = $idkelas LIMIT 1";
$hasil = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    // Redirect menggunakan path yang benar (naik 3 level)
    header("Location: ../../../dashboard.php?hal=kelas/daftarkelas&pesan=notfound");
    exit;
}

$foto = !empty($data['fotokelas']) ? $data['fotokelas'] : 'default.png';
?>

<div class="content-wrapper p-3">
    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-6">

                    <div class="card card-primary shadow-sm">

                        <div class="card-header bg-gradient-primary">
                            <h3 class="card-title">
                                <i class="fas fa-edit"></i> Edit Kelas
                            </h3>
                        </div>

                        <form action="views/user/kelas/proseskelas.php" 
                              method="POST" enctype="multipart/form-data">

                            <input type="hidden" name="idkelas" value="<?= $data['idkelas']; ?>">

                            <div class="card-body">

                                <div class="form-group">
                                    <label>Nama Kelas</label>
                                    <input type="text" name="namakelas"
                                           value="<?= htmlspecialchars($data['namakelas']); ?>"
                                           class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Foto Kelas Saat Ini</label><br>
                                    <img src="uploads/kelas/<?= htmlspecialchars($foto); ?>"
                                         style="width:80px; height:80px; object-fit:cover; border-radius:8px;">
                                </div>

                                <div class="form-group">
                                    <label>Ganti Foto (Opsional)</label>
                                    <input type="file" name="fotokelas" class="form-control-file">
                                    <small class="text-muted">Format JPG/PNG. Kosongkan jika tidak diganti.</small>
                                </div>

                            </div>

                            <div class="card-footer text-right">
                                <a href="dashboard.php?hal=kelas/daftarkelas"
                                   class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>

                                <button type="submit" name="aksi" value="edit"
                                        class="btn btn-primary btn-sm">
                                    <i class="fas fa-save"></i> Update
                                </button>
                            </div>

                        </form>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>