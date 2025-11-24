<?php
// ===============================================
// File: views/user/siswa/daftarsiswa.php
// Deskripsi: Form Tambah & Daftar Siswa
// ===============================================

require_once dirname(__DIR__,3) . '/includes/ceksession.php';
require_once dirname(__DIR__,3) . '/includes/koneksi.php';

// Pesan feedback
$pesan = '';
if (isset($_GET['pesan'])) {
    $p = $_GET['pesan'];
    if ($p=='tambah-ok') $pesan = '<div class="alert alert-success">✅ Data siswa berhasil ditambahkan!</div>';
    elseif ($p=='edit-ok') $pesan = '<div class="alert alert-success">✅ Data siswa berhasil diubah!</div>';
    elseif ($p=='hapus-ok') $pesan = '<div class="alert alert-success">✅ Data siswa berhasil dihapus!</div>';
    elseif ($p=='invalid'||$p=='notfound') $pesan = '<div class="alert alert-danger">❌ Gagal memproses data siswa.</div>';
}

// Ambil data siswa
$sqlSiswa = "SELECT s.*, k.namakelas FROM siswa s LEFT JOIN kelas k ON s.idkelas=k.idkelas ORDER BY s.namasiswa ASC";
$hasilSiswa = mysqli_query($koneksi, $sqlSiswa);

// Ambil daftar kelas untuk select option
$hasilKelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY namakelas ASC");
?>

<div class="content-wrapper p-3">
    <section class="content">
        <div class="container-fluid">
            <?= $pesan; ?>

            <div class="row">
                <!-- Form Tambah -->
                <div class="col-md-4">
                    <div class="card card-success">
                        <div class="card-header bg-gradient-success">
                            <h3 class="card-title"><i class="fas fa-user-plus"></i> Form Tambah Siswa</h3>
                        </div>
                        <form action="views/user/siswa/prosessiswa.php" method="POST" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="form-group">
                                    <label>ID Kelas</label>
                                    <select name="idkelas" class="form-control" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        <?php while($k = mysqli_fetch_assoc($hasilKelas)): ?>
                                        <option value="<?= $k['idkelas']; ?>"><?= htmlspecialchars($k['namakelas']); ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>NIS</label>
                                    <input type="text" name="NIS" class="form-control" placeholder="NIS siswa" required>
                                </div>
                                <div class="form-group">
                                    <label>Nama Siswa</label>
                                    <input type="text" name="namasiswa" class="form-control" placeholder="Nama siswa" required>
                                </div>
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" name="username" class="form-control" placeholder="Username login" required>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="Password login" required>
                                </div>
                                <div class="form-group">
                                    <label>Foto Siswa</label>
                                    <input type="file" name="fotosiswa" class="form-control-file">
                                    <small class="text-muted">Opsional, JPG/PNG</small>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button type="submit" name="aksi" value="tambah" class="btn btn-primary btn-sm">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Daftar Siswa -->
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <h5 class="m-0">Daftar Siswa</h5>
                            <a href="dashboard.php?hal=siswa/daftarsiswa" class="btn btn-light btn-sm text-primary fw-bold">
                                <i class="fa fa-sync"></i> Refresh
                            </a>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-striped table-hover">
                                <thead class="text-center bg-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Kelas</th>
                                        <th>NIS</th>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Foto</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    while($s = mysqli_fetch_assoc($hasilSiswa)):
                                        $foto = !empty($s['fotosiswa']) ? $s['fotosiswa'] : 'default.png';
                                    ?>
                                    <tr>
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td><?= htmlspecialchars($s['namakelas'] ?? '-'); ?></td>
                                        <td><?= htmlspecialchars($s['NIS']); ?></td>
                                        <td><?= htmlspecialchars($s['namasiswa']); ?></td>
                                        <td><?= htmlspecialchars($s['username']); ?></td>
                                        <td class="text-center">
                                            <img src="uploads/siswa/<?= htmlspecialchars($foto); ?>" 
                                                 style="width:45px;height:45px;border-radius:6px;object-fit:cover;">
                                        </td>
                                        <td class="text-center">
                                            <a href="dashboard.php?hal=siswa/editsiswa&id=<?= $s['idsiswa']; ?>" class="btn btn-warning btn-sm me-1">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="views/user/siswa/prosessiswa.php?aksi=hapus&id=<?= $s['idsiswa']; ?>" 
                                               onclick="return confirm('Yakin ingin menghapus data ini?')" 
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
