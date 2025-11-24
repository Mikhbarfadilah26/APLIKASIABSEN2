<?php
// ===============================================
// File : editstatus_absen.php
// Deskripsi : Form Edit Status Absen
// ===============================================

require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

$id = $_GET['id'] ?? 0;
// Gunakan prepared statement atau minimal sanitasi untuk keamanan
$id_bersih = mysqli_real_escape_string($koneksi, $id); 
$data = mysqli_query($koneksi, "SELECT * FROM status_absen WHERE id_status='$id_bersih'");
$s = mysqli_fetch_assoc($data);

if (!$s) {
    // Jika data tidak ditemukan, alihkan
    echo "<script>alert('Data tidak ditemukan'); window.location='dashboard.php?hal=status_absen/daftarstatus_absen';</script>";
    exit;
}
?>

<div class="content-wrapper p-3">
    <section class="content">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-md-6">

                    <div class="card">
                        <div class="card-header bg-warning">
                            <h4 class="m-0"><i class="fa fa-edit"></i> Edit Status Absen</h4>
                        </div>

                        <form action="views/user/status_absen/prosesstatus_absen.php" method="POST">
                            <input type="hidden" name="id_status" value="<?= $s['id_status']; ?>">

                            <div class="card-body">

                                <div class="form-group">
                                    <label>Nama Status</label>
                                    <input type="text" name="nama_status" class="form-control"
                                            value="<?= htmlspecialchars($s['nama_status']); ?>" required>
                                </div>

                            </div>

                            <div class="card-footer text-right">
                                <a href="dashboard.php?hal=status_absen/daftarstatus_absen" class="btn btn-secondary btn-sm">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" name="aksi" value="edit" class="btn btn-primary btn-sm">
                                    <i class="fa fa-save"></i> Simpan Perubahan
                                </button>
                            </div>

                        </form>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>