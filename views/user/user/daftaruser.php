<?php
// ===============================================
// File: views/user/user/daftaruser.php
// Deskripsi: Daftar & Tambah User (Admin/Guru/Operator)
// ===============================================

require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

// Menangani pesan feedback
$pesan = '';
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'berhasil') {
        $pesan = '<div class="alert alert-success">✅ User baru berhasil ditambahkan!</div>';
    } elseif ($_GET['pesan'] == 'update') {
        $pesan = '<div class="alert alert-success">✅ Data user berhasil diperbarui!</div>';
    } elseif ($_GET['pesan'] == 'hapus') {
        $pesan = '<div class="alert alert-success">✅ User berhasil dihapus!</div>';
    } elseif ($_GET['pesan'] == 'gagal') {
        // Tampilkan error SQL jika ada
        $error_msg = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : 'Silakan cek log server.';
        $pesan = '<div class="alert alert-danger">❌ Terjadi Kesalahan! Data gagal diproses. Error: ' . $error_msg . '</div>';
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
                            <h3 class="card-title">
                                <i class="fas fa-user-plus"></i> Form Tambah User
                            </h3>
                        </div>

                        <form action="views/user/user/prosesuser.php" method="POST" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Nama User</label>
                                    <input type="text" name="namauser" class="form-control" placeholder="Nama lengkap" required>
                                </div>

                                <div class="form-group">
                                    <label>Nomor HP</label>
                                    <input type="text" name="nohp" class="form-control" placeholder="08xxxxxxxxxx">
                                </div>

                                <div class="form-group">
                                    <label>Username Login</label>
                                    <input type="text" name="username" class="form-control" placeholder="Username login" required>
                                </div>

                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="Password awal" required>
                                    <small class="text-muted">Password akan di-hash otomatis.</small>
                                </div>

                                <div class="form-group">
                                    <label>Role User</label>
                                    <select name="role" class="form-control" required>
                                        <option value="">-- Pilih Role --</option>
                                        <option value="admin">Admin</option>
                                        <option value="guru">Guru</option>
                                        <option value="operator">Operator</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Foto User</label>
                                    <input type="file" name="fotouser" class="form-control-file">
                                    <small class="text-muted">Opsional, format: jpg / png.</small>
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
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-striped align-middle mb-0">
                                <thead class="bg-light text-center">
                                     <tr>
                                        <th style="width:5%">No</th>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>No HP</th>
                                        <th>Role</th>
                                        <th>Foto</th>
                                        <th style="width:15%">Aksi</th>
                                     </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $no = 1;
                                    $sqlUser = "SELECT * FROM user ORDER BY iduser DESC";
                                    $hasil = mysqli_query($koneksi, $sqlUser);

                                    while ($u = mysqli_fetch_assoc($hasil)) :
                                        $foto = !empty($u['fotouser']) ? $u['fotouser'] : 'default.png';
                                    ?>
                                        <tr>
                                            <td class="text-center"><?= $no++; ?></td>
                                            <td><?= htmlspecialchars($u['namauser']); ?></td>
                                            <td><?= htmlspecialchars($u['username']); ?></td>
                                            <td><?= htmlspecialchars($u['nohp']); ?></td>
                                            <td class="text-center">
                                                <span class="badge badge-pill 
                                                    <?= $u['role'] == 'admin' ? 'badge-danger' : ($u['role'] == 'guru' ? 'badge-success' : 'badge-info'); ?>">
                                                    <?= ucfirst($u['role']); ?>
                                                </span>
                                            </td>

                                            <td class="text-center">
                                                <img src="uploads/user/<?= $foto; ?>" 
                                                     style="width:35px;height:35px;border-radius:50%;object-fit:cover;">
                                            </td>

                                            <td class="text-center">
                                                <a href="dashboard.php?hal=user/edituser&id=<?= $u['iduser']; ?>"
                                                    class="btn btn-warning btn-sm" title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                                <a href="views/user/user/prosesuser.php?aksi=hapus&id=<?= $u['iduser']; ?>"
                                                    onclick="return confirm('Yakin ingin menghapus user: <?= htmlspecialchars($u['namauser']); ?>?')"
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