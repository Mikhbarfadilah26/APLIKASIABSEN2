<?php
// ===============================================
// File : daftarstatus_absen.php
// Deskripsi : Daftar & Tambah Status Absen
// ===============================================

require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

// Menangani pesan feedback
$pesan = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'sukses_tambah') {
        $pesan = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> Data **Status Absen** berhasil ditambahkan!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>';
    } elseif ($_GET['status'] == 'sukses_edit') {
        $pesan = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> Data **Status Absen** berhasil diubah!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>';
    } elseif ($_GET['status'] == 'sukses_hapus') {
        $pesan = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> Data **Status Absen** berhasil dihapus!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>';
    } elseif ($_GET['status'] == 'gagal') {
        $pesan = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-times-circle"></i> Terjadi Kesalahan! Data gagal diproses.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>';
    }
}
?>

<div class="content-wrapper p-3">
    <section class="content">
        <div class="container-fluid">

            <?= $pesan; ?>

            <div class="row">

                <div class="col-md-4">
                    <div class="card card-success">
                        <div class="card-header bg-gradient-success">
                            <h3 class="card-title"><i class="fa fa-plus"></i> Tambah Status Absen</h3>
                        </div>

                        <form action="views/user/status_absen/prosesstatus_absen.php" method="POST">
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Nama Status</label>
                                    <input type="text" name="nama_status" class="form-control"
                                            placeholder="Contoh: Hadir / Izin / Sakit" required>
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
                            <h5 class="m-0">Daftar Status Absen</h5>
                            <a href="dashboard.php?hal=status_absen/daftarstatus_absen"
                                class="btn btn-light btn-sm text-primary fw-bold">
                                <i class="fa fa-sync"></i> Refresh
                            </a>
                        </div>

                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-striped mb-0">
                                <thead class="bg-light text-center">
                                    <tr>
                                        <th style="width:5%">No</th>
                                        <th>Nama Status</th>
                                        <th style="width:15%">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $no = 1;
                                    $sql = "SELECT * FROM status_absen ORDER BY id_status ASC";
                                    $hasil = mysqli_query($koneksi, $sql);

                                    while ($s = mysqli_fetch_assoc($hasil)) :
                                    ?>
                                        <tr>
                                            <td class="text-center"><?= $no++; ?></td>
                                            <td><?= htmlspecialchars($s['nama_status']); ?></td>

                                            <td class="text-center">
                                                <a href="dashboard.php?hal=status_absen/editstatus_absen&id=<?= $s['id_status']; ?>"
                                                    class="btn btn-warning btn-sm me-1" title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                                <a href="views/user/status_absen/prosesstatus_absen.php?aksi=hapus&id=<?= $s['id_status']; ?>"
                                                    onclick="return confirm('Yakin ingin menghapus status absensi: <?= htmlspecialchars($s['nama_status']); ?>?')"
                                                    class="btn btn-danger btn-sm" title="Hapus">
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