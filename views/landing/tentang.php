<?php
// views/landing/tentang.php
// Konten ini diasumsikan diapit oleh pages/landing/header.php dan footer.php
?>
<div class="content-wrapper p-0">
    <div class="content-header">
        <div class="container">
            </div>
    </div>

    <div class="container my-5 fade-scroll">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header text-white text-center">
                        <h2 class="font-weight-bold mb-0">
                            <i class="fas fa-info-circle mr-2"></i> Tentang Aplikasi Absensi Digital
                        </h2>
                    </div>
                    <div class="card-body p-5">

                        <h4 class="text-secondary mb-4">Pengenalan Singkat</h4>
                        <p class="lead text-justify">
                            Aplikasi Absensi Digital ini dirancang khusus untuk
                            <strong>SMK NEGERI 1 KARANG BARU</strong> sebagai solusi modern
                            dalam manajemen kehadiran seluruh civitas akademika. Sistem ini
                            menggantikan absensi manual yang sering memakan waktu dan rawan kesalahan.
                        </p>

                        <hr class="my-4">

                        <h4 class="text-secondary mb-3">Tujuan Utama</h4>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <strong>Akurasi Data:</strong> Setiap catatan kehadiran terekam secara real-time dan tepat.
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-chart-line text-success mr-2"></i>
                                <strong>Efisiensi:</strong> Menghemat waktu rekapitulasi dan pelaporan data absensi.
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-eye text-success mr-2"></i>
                                <strong>Transparansi:</strong> Data dapat dipantau kapan saja oleh yang berwenang.
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-sync-alt text-success mr-2"></i>
                                <strong>Integrasi:</strong> Data siap dikirim ke sistem informasi sekolah lainnya.
                            </li>
                        </ul>

                        <hr class="my-4">

                        <div class="text-center mt-4">
                            <p class="font-italic text-muted">
                                "Aplikasi ini adalah bentuk komitmen kami dalam mewujudkan lingkungan sekolah yang
                                Cepat, Akurat, dan Terintegrasi."
                            </p>
                        </div>

                        <div class="text-center back-to-welcome">
                            <a href="index.php?hal=home" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-home mr-2"></i> Kembali ke Halaman Utama
                            </a>
                            <p class="text-muted mt-3 mb-0">SMK NEGERI 1 KARANG BARU</p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const scrollElements = document.querySelectorAll('.fade-scroll');
    const scrollAnimation = () => {
        scrollElements.forEach((el) => {
            const position = el.getBoundingClientRect().top;
            if (position < window.innerHeight - 100) {
                el.classList.add('active');
            }
        });
    };
    window.addEventListener('scroll', scrollAnimation);
    window.addEventListener('load', scrollAnimation);
</script>