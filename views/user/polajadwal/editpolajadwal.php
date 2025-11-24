<?php
require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

$id = $_GET['id'] ?? 0;
$id_bersih = mysqli_real_escape_string($koneksi, $id); 
$q = mysqli_query($koneksi, "SELECT * FROM polajadwal WHERE idpola='$id_bersih'");
$p = mysqli_fetch_assoc($q);

if (!$p) {
    echo "<script>alert('Data tidak ditemukan');window.location='dashboard.php?hal=polajadwal/daftarpolaJadwal';</script>";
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
                            <h4><i class="fa fa-edit"></i> Edit Pola Jadwal</h4>
                        </div>

                        <form action="views/user/polajadwal/prosespolajadwal.php" method="POST">
                            <input type="hidden" name="idpola" value="<?= $p['idpola']; ?>">

                            <div class="card-body">

                                <div class="form-group">
                                    <label>Nama Pola</label>
                                    <input type="text" name="nama_pola" class="form-control"
                                            value="<?= htmlspecialchars($p['nama_pola']); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Jam Masuk Ideal</label>
                                    <input type="time" name="jam_masuk_ideal" class="form-control"
                                            value="<?= $p['jam_masuk_ideal']; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Jam Pulang Ideal</label>
                                    <input type="time" name="jam_pulang_ideal" class="form-control"
                                            value="<?= $p['jam_pulang_ideal']; ?>" required>
                                </div>

                            </div>

                            <div class="card-footer text-right">
                                <a href="dashboard.php?hal=polajadwal/daftarpolaJadwal" class="btn btn-secondary btn-sm">Kembali</a>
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
