<?php
// views/otentikasisiswa/login.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$login_error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>

<div class="content">
  <style>
    .login-page-siswa {
      min-height: calc(100vh - 120px); /* kira2 minus navbar + footer */
      display: flex;
      align-items: center;
      justify-content: center; /* Memastikan seluruh konten (row) berada di tengah halaman */
      background: #ffffff; 
    }

    /* --- PERBAIKAN: Mengatur lebar kolom agar form menjadi lebih sentris --- */
    /* Kita ganti col-md-6 menjadi col-md-4 agar form lebih fokus di tengah */
    /* atau biarkan col-md-6, tapi pastikan form-card memiliki max-width yang tepat */

    /* Menghapus atau menimpa kelas Bootstrap yang mungkin membatasi form terlalu jauh ke kiri/kanan */
    .row.justify-content-center.w-100 {
        /* Pastikan elemen row menggunakan justify-content: center (default Bootstrap) */
        justify-content: center !important; 
    }
    
    .col-md-6.fade-in-up-login {
        /* Menggunakan max-width yang lebih kecil pada kolom untuk memusatkan form yang sudah kecil */
        max-width: 420px; /* Lebar maksimum form */
        flex: 0 0 auto; /* Nonaktifkan properti flex default col-md-6 jika bermasalah */
        width: 100%;
    }
    /* --- END PERBAIKAN --- */

    .login-card-siswa {
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 12px 30px rgba(0,0,0,0.12);
      padding: 40px 32px;
      position: relative;
      overflow: hidden;
      width: 100%;
      max-width: 420px; /* lebar form */
      margin: 0 auto; /* Memastikan form card benar-benar di tengah kolomnya */
    }

    .school-logo {
      display: block;
      margin: 0 auto 24px;
      max-width: 120px;
      height: auto;
    }

    .login-title {
      font-weight: 700;
      font-size: 1.6rem;
      text-align: center;
      margin-bottom: 0.3rem;
    }

    .login-subtitle {
      font-size: 0.95rem;
      text-align: center;
      color: #6c757d;
      margin-bottom: 1.8rem;
    }

    .form-control-login {
      border-radius: 12px;
      padding: 10px 12px;
    }

    .btn-login-siswa {
      border-radius: 12px;
      font-weight: 600;
      letter-spacing: .4px;
      padding: 10px 0;
      width: 100%;
    }

    .fade-in-up-login {
      opacity: 0;
      transform: translateY(10px);
      animation: fadeInUpLogin .6s ease-out forwards;
    }

    @keyframes fadeInUpLogin {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .alert-danger {
      border-radius: 12px;
      padding: 8px 12px;
      margin-bottom: 16px;
    }

    .text-center a {
      text-decoration: none;
    }
  </style>

  <div class="container login-page-siswa">
    <div class="row justify-content-center w-100">
      <div class="col-md-6 fade-in-up-login"> 

        <div class="login-card-siswa">

          <img src="asset/dist/img/smk.png" alt="Logo Sekolah" class="school-logo">

          <h2 class="login-title">Login Siswa</h2>
          <p class="login-subtitle">
            Masukkan NIS untuk mengakses dashboard absensi.
          </p>

          <?php if (!empty($login_error)) : ?>
            <div class="alert alert-danger text-center py-2">
              <?= htmlspecialchars($login_error); ?>
            </div>
          <?php endif; ?>

          <form action="index.php?hal=login_siswa&aksi=proseslogin" method="POST" autocomplete="off">
            <div class="form-group mb-3">
              <label for="nis" class="font-weight-semibold">NIS</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">
                    <i class="fas fa-id-card"></i>
                  </span>
                </div>
                <input
                  type="text"
                  name="nis"
                  id="nis"
                  class="form-control form-control-login"
                  placeholder="Contoh: 202312345"
                  required
                >
              </div>
              <small class="form-text text-muted">
                Gunakan NIS yang terdaftar di sekolah.
              </small>
            </div>

            <button type="submit" class="btn btn-primary btn-login-siswa mt-3">
              Masuk ke Dashboard
            </button>
          </form>

          <div class="text-center mt-3">
            <a href="index.php?hal=home" class="small">
              &larr; Kembali ke Beranda
            </a>
          </div>

        </div>

      </div>
    </div>
  </div>
</div>