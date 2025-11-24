<?php
// views/otentikasisiswa/register_siswa.php

$base_url = BASE_URL;
$action_url = "index.php?hal=register_siswa&aksi=prosesregister";
$pesan_error = $_SESSION['register_error'] ?? '';
unset($_SESSION['register_error']);

// Ambil daftar kelas dari DB
require_once 'includes/koneksi.php';
$kelas = [];
$query = "SELECT idkelas, namakelas FROM kelas ORDER BY namakelas ASC";
$result = $koneksi->query($query);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $kelas[] = $row;
    }
}
?>

<div class="content-wrapper">
    <div class="content">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-7">
                    <div class="card card-success card-outline shadow-lg">

                        <div class="card-header text-center">
                            <h3 class="card-title font-weight-bold">Daftar Siswa Baru</h3>
                            <p class="text-muted mb-0">Isi data dengan benar sesuai data sekolah.</p>
                        </div>

                        <div class="card-body">

                            <?php if ($pesan_error): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-circle mr-2"></i> <?= $pesan_error ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            <?php endif; ?>

                            <form action="<?= $action_url ?>" method="POST" enctype="multipart/form-data">

                                <!-- NIS -->
                                <div class="form-group">
                                    <label for="nis">NIS</label>
                                    <input type="text" class="form-control" id="nis" name="NIS" required>
                                </div>

                                <!-- Nama Siswa -->
                                <div class="form-group">
                                    <label for="namasiswa">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="namasiswa" name="namasiswa" required>
                                </div>

                                <!-- Username -->
                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>

                                <!-- Password + tombol mata -->
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="password" name="password" required>
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pilih Kelas -->
                                <div class="form-group">
                                    <label for="idkelas">Kelas</label>
                                    <select name="idkelas" id="idkelas" class="form-control" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        <?php foreach ($kelas as $k): ?>
                                            <option value="<?= htmlspecialchars($k['idkelas']) ?>">
                                                <?= htmlspecialchars($k['namakelas']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Foto -->
                                <div class="form-group">
                                    <label for="fotosiswa">Foto Siswa (Opsional)</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="fotosiswa" name="fotosiswa">
                                            <label class="custom-file-label" for="fotosiswa">Pilih foto</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-success btn-block">
                                        <i class="fas fa-user-graduate mr-1"></i> Daftar Siswa
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="card-footer text-center">
                            <p class="mb-0">Sudah punya akun? <a href="index.php?hal=login_siswa">Login di sini</a></p>
                            <a href="index.php?hal=home" class="text-sm">
                                <i class="fas fa-home mr-1"></i> Kembali ke Beranda
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS toggle show/hide password -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('togglePassword');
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
