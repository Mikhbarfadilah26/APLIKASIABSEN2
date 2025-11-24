<?php
// ===============================================
// File: views/user/kelas/daftarkelas.php
// Deskripsi: Daftar & Tambah Kelas
// ===============================================

require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

// --- Logic Feedback Pesan Status (TAMBAHAN) ---
$pesan = '';
if (isset($_GET['pesan'])) {
    $p = $_GET['pesan'];
    if ($p == 'tambah-ok') {
        $pesan = '<div class="alert alert-success alert-dismissible fade show">✅ Data Kelas **berhasil** ditambahkan!</div>';
    } elseif ($p == 'edit-ok') {
        $pesan = '<div class="alert alert-success alert-dismissible fade show">✅ Data Kelas **berhasil** diubah!</div>';
    } elseif ($p == 'hapus-ok') {
        $pesan = '<div class="alert alert-success alert-dismissible fade show">✅ Data Kelas **berhasil** dihapus!</div>';
    } elseif ($p == 'invalid' || $p == 'notfound') {
        $pesan = '<div class="alert alert-danger alert-dismissible fade show">❌ Gagal memproses data kelas.</div>';
    }
}

// Ambil data kelas
$sqlKelas = "SELECT * FROM kelas ORDER BY namakelas ASC";
$hasilKelas = mysqli_query($koneksi, $sqlKelas);
?>

<div class="content-wrapper p-3">
    <section class="content">
        <div class="container-fluid">
            <?= $pesan; ?>

            <div class="row">
                <div class="col-md-4">
                    <div class="card card-success">
                        <div class="card-header bg-gradient-success">
                            <h3 class="card-title">
                                <i class="fas fa-layer-group"></i> Form Tambah Kelas
                            </h3>
                        </div>

                        <form action="views/user/kelas/proseskelas.php"
                              method="POST" enctype="multipart/form-data">

                            <div class="card-body">
                                <div class="form-group">
                                    <label>Nama Kelas</label>
                                    <input type="text" name="namakelas" class="form-control"
                                           placeholder="Masukkan nama kelas" required>
                                </div>

                                <div class="form-group">
                                    <label>Foto Kelas</label>
                                    <input type="file" name="fotokelas"
                                           class="form-control-file">
                                    <small class="text-muted">Opsional, format: JPG/PNG</small>
                                </div>
                            </div>

                            <div class="card-footer text-right">
                                <button type="reset" class="btn btn-warning btn-sm">
                                    <i class="fas fa-retweet"></i> Reset
                                </button>
                                <button type="submit" name="aksi" value="tambah"
                                        class="btn btn-primary btn-sm">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white d-flex justify-content-between">
                            <h5 class="m-0">Daftar Kelas</h5>
                            <a href="dashboard.php?hal=kelas/daftarkelas"
                               class="btn btn-light btn-sm text-primary fw-bold"
                               style="font-size: 1rem;">
                                <i class="fa fa-sync"></i> Refresh
                            </a>
                        </div>

                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-striped align-middle mb-0">
                                <thead class="text-center bg-light">
                                    <tr>
                                        <th style="width:5%">No</th>
                                        <th>Nama Kelas</th>
                                        <th>Foto</th>
                                        <th style="width:15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    while ($k = mysqli_fetch_assoc($hasilKelas)) :
                                        $foto = !empty($k['fotokelas']) ? $k['fotokelas'] : 'default.png';
                                    ?>
                                    <tr>
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td><?= htmlspecialchars($k['namakelas']); ?></td>
                                        <td class="text-center">
                                            <img src="uploads/kelas/<?= htmlspecialchars($foto); ?>"
                                                 alt="Foto Kelas"
                                                 style="width:45px;height:45px;object-fit:cover;border-radius:6px;">
                                        </td>
                                        <td class="text-center">
                                            <a href="dashboard.php?hal=kelas/editkelas&id=<?= $k['idkelas']; ?>"
                                               class="btn btn-warning btn-sm me-1" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>

                                            <a href="views/user/kelas/proseskelas.php?aksi=hapus&id=<?= $k['idkelas']; ?>"
                                               onclick="return confirm('Yakin ingin menghapus kelas ini?')"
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

            </div> </div>
    </section>
</div>