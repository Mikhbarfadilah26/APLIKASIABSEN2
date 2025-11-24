<?php
// views/otentikasiuser/register.php

$base_url   = BASE_URL;
$action_url = "index.php?hal=register_user&aksi=prosesregister";

$pesan_error = $_SESSION['register_error'] ?? '';
unset($_SESSION['register_error']);

$pesan_sukses = $_SESSION['register_success'] ?? '';
unset($_SESSION['register_success']);
?>

<div class="content-wrapper">
    <div class="content">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card card-primary card-outline shadow-lg">
                        <div class="card-header text-center">
                            <h3 class="card-title font-weight-bold">Daftar User/Admin Baru</h3>
                            <p class="text-muted mb-0">Pilih role sesuai kebutuhan.</p>
                        </div>

                        <div class="card-body">

                            <?php if ($pesan_error): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-triangle mr-2"></i> <?= $pesan_error ?>
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                </div>
                            <?php endif; ?>

                            <?php if ($pesan_sukses): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle mr-2"></i> <?= $pesan_sukses ?>
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                </div>
                            <?php endif; ?>

                            <form action="<?= $action_url ?>" method="POST" enctype="multipart/form-data">

                                <div class="form-group">
                                    <label for="role">Role</label>
                                    <select id="role" name="level" class="form-control" required>
                                        <option value="">-- Pilih Role --</option>
                                        <option value="Admin">Admin</option>
                                        <option value="Guru">Guru</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="namauser">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="namauser" name="namauser" required>
                                </div>

                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                    <small class="form-text text-muted">Username untuk login.</small>
                                </div>

                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <div class="input-group" id="user-password-group">
                                        <input type="password" class="form-control" id="password" name="password" required>
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button" id="toggleUserPassword">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="nohp">Nomor Handphone</label>
                                    <input type="text" class="form-control" id="nohp" name="nohp" required>
                                </div>

                                <div class="form-group">
                                    <label for="fotouser">Foto Profil (Opsional)</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="fotouser" name="fotouser">
                                            <label class="custom-file-label" for="fotouser">Pilih file foto</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-user-plus mr-1"></i> Daftar Sekarang
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="card-footer text-center">
                            <p class="mb-0">Sudah punya akun? <a href="index.php?hal=login_user">Login di sini</a></p>
                            <a href="index.php?hal=home" class="text-sm"><i class="fas fa-home mr-1"></i> Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS Toggle Password -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('toggleUserPassword');
    const passwordInput = document.getElementById('password');
    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
            const icon = this.querySelector('i');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    }
});
</script>
