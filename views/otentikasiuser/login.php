<?php
// views/otentikasiuser/login.php

// Ambil pesan error/sukses dari session
$error  = $_SESSION['login_error']  ?? '';
$sukses = $_SESSION['register_success'] ?? '';

unset($_SESSION['login_error'], $_SESSION['register_success']);

// Jika sudah login sebagai admin / guru / operator → arahkan ke dashboard.php
if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'guru', 'operator'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<style>
  .login-wrapper {
    min-height: calc(100vh - 180px);
    display: flex;
    justify-content: center;
    align-items: center;
  }

  /* Membesarkan form login */
  .card {
    width: 480px;
    max-width: 100%;
    border-radius: 16px !important;
  }

  .toggle-password {
    position: absolute;
    right: 15px;
    top: 38px;
    cursor: pointer;
    color: #777;
  }

  /* Logo tampil ASLI tanpa bingkai / dekorasi */
  .login-logo {
    width: 150px;
    height: auto;
    object-fit: contain;
    border-radius: 0;
    box-shadow: none;
    background: none;
  }
</style>

<div class="login-wrapper">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">

        <div class="card shadow-lg border-0">
          <div class="card-body p-4">

            <!-- LOGO -->
            <div class="text-center mb-3">
              <img src="asset/dist/img/ee.jpeg" alt="Logo" class="login-logo">
            </div>

            <h3 class="text-center mb-4">Login User (Admin / Guru)</h3>

            <?php if ($error): ?>
              <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($sukses): ?>
              <div class="alert alert-success"><?= htmlspecialchars($sukses) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php?hal=login_user&aksi=proseslogin">

              <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input 
                  type="text" 
                  name="username" 
                  id="username" 
                  class="form-control" 
                  required 
                  autocomplete="username">
              </div>

              <div class="mb-3 position-relative">
                <label for="password" class="form-label">Password</label>
                <input 
                  type="password" 
                  name="password" 
                  id="password" 
                  class="form-control" 
                  required 
                  autocomplete="current-password">
                <span class="toggle-password" onclick="togglePassword()">👁️</span>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-primary">Login</button>
              </div>

            </form>

            <div class="text-center mt-3">
              <a href="index.php?hal=register_user">Belum punya akun? Daftar di sini</a>
              <hr>
              <a href="index.php?hal=home">← Kembali ke Beranda</a>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
function togglePassword() {
  const input = document.getElementById('password');
  input.type = input.type === 'password' ? 'text' : 'password';
}
</script>
