<?php
require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

$pesan = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'sukses') {
        $pesan = '<div class="alert alert-success alert-dismissible fade show">✅ Data Pola Jadwal berhasil diproses!</div>';
    } elseif ($_GET['status'] == 'gagal') {
        $pesan = '<div class="alert alert-danger alert-dismissible fade show">❌ Terjadi Kesalahan! Data gagal diproses.</div>';
    }
}
?>

<div class="content-wrapper p-3">
    <section class="content">
        <div class="container-fluid">
            <?= $pesan; ?>
            <div class="row">

                <!-- FORM TAMBAH -->
                <div class="col-md-4">
                    <div class="card card-success">
                        <div class="card-header bg-gradient-success">
                            <h3 class="card-title"><i class="fa fa-clock"></i> Tambah Pola Jadwal</h3>
                        </div>

                        <form action="views/user/polajadwal/prosespolajadwal.php" method="POST">
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Nama Pola</label>
                                    <input type="text" name="nama_pola" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Jam Masuk Ideal</label>
                                    <input type="time" name="jam_masuk_ideal" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Jam Pulang Ideal</label>
                                    <input type="time" name="jam_pulang_ideal" class="form-control" required>
                                </div>

                            </div>

                            <div class="card-footer text-right">
                                <button type="reset" class="btn btn-warning btn-sm">
                                    <i class="fas fa-retweet"></i> Reset
                                </button>
                                <button type="submit" name="aksi" value="tambah" class="btn btn-primary btn-sm">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            <div class="col-md-8">
    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="m-0">Daftar Pola Jadwal</h5>
            <a href="dashboard.php?hal=polajadwal/daftarpolaJadwal" 
               class="btn btn-warning btn-sm text-dark fw-bold">
                <i class="fa fa-sync"></i> Refresh
            </a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">

                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="bg-light text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Pola</th>
                                        <th>Jam Masuk</th>
                                        <th>Jam Pulang</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $no = 1;
                                    $hasil = mysqli_query($koneksi, "SELECT * FROM polajadwal ORDER BY idpola DESC");
                                    while ($p = mysqli_fetch_assoc($hasil)) :
                                    ?>
                                    <tr>
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td><?= htmlspecialchars($p['nama_pola']); ?></td>
                                        <td><?= $p['jam_masuk_ideal']; ?></td>
                                        <td><?= $p['jam_pulang_ideal']; ?></td>

                                        <td class="text-center">
                                            <a href="dashboard.php?hal=polajadwal/editpolajadwal&id=<?= $p['idpola']; ?>"
                                                class="btn btn-warning btn-sm">
                                                <i class="fa fa-edit"></i>
                                            </a>

                                            <a href="views/user/polajadwal/prosespolajadwal.php?aksi=hapus&id=<?= $p['idpola']; ?>"
                                                onclick="return confirm('Yakin ingin menghapus pola ini?')"
                                                class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
</div>
