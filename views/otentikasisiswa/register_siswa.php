<?php
// views/otentikasisiswa/register_siswa.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base_url    = BASE_URL;
$action_url  = "index.php?hal=register_siswa&aksi=prosesregister";
$pesan_error = $_SESSION['register_error'] ?? '';
unset($_SESSION['register_error']);

// Ambil daftar kelas dari DB
require_once 'includes/koneksi.php';
$kelas = [];
$query  = "SELECT idkelas, namakelas FROM kelas ORDER BY namakelas ASC";
$result = $koneksi->query($query);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $kelas[] = $row;
    }
}
?>

<style>
    .register-page-siswa {
        min-height: calc(100vh - 120px);
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f3f6ff;
    }

    .card-register-siswa {
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.12);
        border: none;
    }

    .card-register-siswa .card-header {
        background: #ffffff;
        color: #111827;
        padding: 20px 20px 12px;
        border-bottom: 1px solid #e5e7eb;
    }

    .register-logo-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 6px;
    }

    .register-logo {
        /* logo smk.png apa adanya, tanpa bingkai */
        display: block;
        max-width: 90px;
        height: auto;
        margin-bottom: 10px;
    }

    .card-register-siswa .card-title {
        font-size: 1.4rem;
        margin-bottom: 0;
        font-weight: 700;
        text-align: center;
    }

    .card-register-siswa .card-body {
        padding: 22px 22px 20px;
        background: #ffffff;
    }

    .card-register-siswa .card-footer {
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
        padding: 12px 18px 14px;
    }

    .form-group label {
        font-weight: 600;
        font-size: 0.92rem;
        color: #111827;
    }

    .form-control,
    .custom-file-input,
    .custom-file-label {
        border-radius: 10px !important;
        border: 1px solid #d1d5db;
        transition: all 0.2s ease;
    }

    .form-control:focus,
    .custom-file-input:focus ~ .custom-file-label {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.15rem rgba(37, 99, 235, 0.25);
    }

    .custom-file-label::after {
        content: "Pilih";
    }

    .btn-register-siswa {
        border-radius: 12px;
        font-weight: 600;
        letter-spacing: .02em;
        padding: 10px 0;
        width: 100%;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .btn-register-siswa:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(22, 163, 74, 0.35);
    }

    .alert-danger {
        border-radius: 10px;
        padding: 9px 12px;
        font-size: 0.9rem;
    }

    .text-sm {
        font-size: 0.85rem;
    }

    .link-underline-none {
        text-decoration: none !important;
    }
</style>

<div class="content-wrapper">
    <div class="content">
        <div class="container py-5 register-page-siswa">
            <div class="row justify-content-center w-100">
                <div class="col-md-7 col-lg-6">
                    <div class="card card-register-siswa shadow-lg">

                        <div class="card-header text-center">
                            <div class="register-logo-wrapper">
                                <!-- LOGO SMK TANPA BINGKAI -->
                                <img src="<?= $base_url ?>asset/dist/img/smk.png"
                                     alt="Logo SMK"
                                     class="register-logo">
                            </div>
                            <h3 class="card-title">Daftar Siswa</h3>
                        </div>

                        <div class="card-body">

                            <?php if ($pesan_error): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-circle mr-2"></i> <?= htmlspecialchars($pesan_error) ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            <?php endif; ?>

                            <form action="<?= $action_url ?>" method="POST" enctype="multipart/form-data" autocomplete="off">

                                <!-- NIS -->
                                <div class="form-group">
                                    <label for="nis">NIS</label>
                                    <input type="text" class="form-control" id="nis" name="NIS" required
                                           placeholder="Contoh: 202312345">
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

                                <!-- Password + toggle -->
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <div class="input-group">
                                        <input type="password"
                                               class="form-control"
                                               id="password"
                                               name="password"
                                               required>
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
                                            <input type="file"
                                                   class="custom-file-input"
                                                   id="fotosiswa"
                                                   name="fotosiswa"
                                                   accept="image/*">
                                            <label class="custom-file-label" for="fotosiswa">
                                                Pilih foto
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-success btn-register-siswa">
                                        <i class="fas fa-user-graduate mr-1"></i> Daftar
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="card-footer text-center">
                            <p class="mb-1 text-sm">
                                Sudah punya akun?
                                <a href="index.php?hal=login_siswa" class="link-underline-none">
                                    Login di sini
                                </a>
                            </p>
                            <a href="index.php?hal=home" class="text-sm link-underline-none">
                                <i class="fas fa-home mr-1"></i> Kembali ke Beranda
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS toggle show/hide password + label file -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn      = document.getElementById('togglePassword');
    const passwordInput  = document.getElementById('password');
    const fileInput      = document.getElementById('fotosiswa');
    const fileLabel      = document.querySelector('label[for="fotosiswa"].custom-file-label');

    // Toggle show/hide password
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

    // Ubah teks label saat pilih file
    if (fileInput && fileLabel) {
        fileInput.addEventListener('change', function () {
            const fileName = this.files && this.files.length > 0 ? this.files[0].name : 'Pilih foto';
            fileLabel.textContent = fileName;
        });
    }
});
</script>
