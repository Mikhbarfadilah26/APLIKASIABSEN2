<?php
// views/landing/panduan.php
// Konten ini diasumsikan diapit oleh pages/landing/header.php dan footer.php
?>
<div class="content-wrapper p-0">
    <div class="content-header">
        <div class="container">
            </div>
    </div>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header text-white text-center" 
                         style="background: linear-gradient(90deg, #33AEFF, #0062E6);">
                        <h2 class="font-weight-bold mb-0">
                            <i class="fas fa-book-open mr-2"></i> Panduan Penggunaan Aplikasi
                        </h2>
                    </div>
                    <div class="card-body p-5">

                        <h4 class="text-secondary mb-4">1. Panduan untuk Siswa</h4>
                        <p class="lead text-justify">
                            Sebagai siswa, fokus utama Anda adalah mencatat kehadiran harian (masuk dan pulang) serta memantau riwayat absen.
                        </p>
                        
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item">
                                <i class="fas fa-sign-in-alt text-info mr-2"></i>
                                **Login:** Gunakan NIS/NISN sebagai *username* dan *password* yang telah terdaftar.
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-clock text-info mr-2"></i>
                                **Absen Masuk:** Dilakukan pada halaman 'Absen' dengan menekan tombol **Absen Masuk** sesuai jam yang ditentukan.
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-history text-info mr-2"></i>
                                **Riwayat Kehadiran:** Cek rekapitulasi kehadiran Anda di menu 'Riwayat Absen'.
                            </li>
                        </ul>

                        <hr class="my-4">

                        <h4 class="text-secondary mb-4">2. Panduan untuk User/Admin</h4>
                        <p class="lead text-justify">
                            Sebagai Admin atau User yang berwenang, Anda memiliki akses penuh ke manajemen data sekolah dan laporan absensi.
                        </p>
                        
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item">
                                <i class="fas fa-user-tie text-warning mr-2"></i>
                                **Manajemen Siswa & Kelas:** Tambah, Edit, dan Hapus data siswa serta kelas pada menu 'Siswa' dan 'Kelas'.
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-calendar-check text-warning mr-2"></i>
                                **Monitoring Kehadiran:** Lihat ringkasan absensi harian secara *real-time* di menu 'Kehadiran' (untuk memvalidasi ketidakhadiran).
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-file-export text-warning mr-2"></i>
                                **Laporan:** Buat laporan kehadiran bulanan/tahunan dan cetak di menu 'Laporan'.
                            </li>
                        </ul>

                        <hr class="my-4">

                        <div class="text-center back-to-welcome">
                            <a href="index.php?hal=home" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-home mr-2"></i> Kembali ke Halaman Utama
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>