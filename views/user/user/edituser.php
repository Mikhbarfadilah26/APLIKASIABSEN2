<?php
// ===============================================
// File: views/user/user/edituser.php
// Deskripsi: Form Edit User
// ===============================================

require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('ID user tidak ditemukan'); window.location='dashboard.php?hal=user/daftaruser';</script>";
    exit;
}

$id = intval($_GET['id']);
$data = mysqli_query($koneksi, "SELECT * FROM user WHERE iduser = $id");
$user = mysqli_fetch_assoc($data);

if (!$user) {
    echo "<script>alert('User tidak ditemukan'); window.location='dashboard.php?hal=user/daftaruser';</script>";
    exit;
}
?>

<div class="content-wrapper p-3">
    <section class="content">
        <div class="container-fluid">

            <div class="col-md-6 mx-auto">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h3 class="card-title"><i class="fa fa-edit"></i> Edit User</h3>
                    </div>

                    <form action="views/user/user/prosesuser.php" method="POST" enctype="multipart/form-data">
                        <div class="card-body">

                            <input type="hidden" name="iduser" value="<?= $user['iduser']; ?>">
                            
                            <div class="form-group">
                                <label>Nama User</label>
                                <input type="text" name="namauser" class="form-control"
                                        value="<?= htmlspecialchars($user['namauser']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label>No HP</label>
                                <input type="text" name="nohp" class="form-control"
                                        value="<?= htmlspecialchars($user['nohp']); ?>">
                            </div>

                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control"
                                        value="<?= htmlspecialchars($user['username']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label>Password (kosongkan jika tidak diganti)</label>
                                <input type="password" name="password" class="form-control" placeholder="Password baru">
                            </div>

                            <div class="form-group">
                                <label>Role</label>
                                <select name="role" class="form-control" required>
                                    <option value="admin"   <?= $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    <option value="guru"    <?= $user['role'] == 'guru' ? 'selected' : ''; ?>>Guru</option>
                                    <option value="operator"<?= $user['role'] == 'operator' ? 'selected' : ''; ?>>Operator</option>
                                </select>
                            </div>


                            <div class="form-group">
                                <label>Foto User (opsional)</label><br>
                                <img src="uploads/user/<?= $user['fotouser'] ?: 'default.png'; ?>"
                                     style="width:60px;height:60px;border-radius:50%;object-fit:cover;margin-bottom:10px;">
                                <input type="file" name="fotouser" class="form-control-file">
                            </div>

                        </div>

                        <div class="card-footer text-right">
                            <a href="dashboard.php?hal=user/daftaruser" class="btn btn-secondary btn-sm">
                                <i class="fa fa-arrow-left"></i> Kembali
                            </a>

                            <button type="submit" name="aksi" value="edit" class="btn btn-warning btn-sm">
                                <i class="fa fa-save"></i> Update
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </section>
</div>