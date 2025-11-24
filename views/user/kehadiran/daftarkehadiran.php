<?php
require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

// Ambil data siswa
$sqlSiswa = "SELECT idsiswa, NIS, namasiswa FROM siswa ORDER BY namasiswa ASC";
$hasilSiswa = mysqli_query($koneksi, $sqlSiswa);

// Ambil status absen
$sqlStatus = "SELECT * FROM status_absen ORDER BY nama_status ASC";
$hasilStatus = mysqli_query($koneksi, $sqlStatus);

// Ambil daftar user untuk dropdown (PERUBAHAN BARU)
$sqlUser = "SELECT iduser, namauser, role FROM user ORDER BY namauser ASC";
$hasilUser = mysqli_query($koneksi, $sqlUser);

// Ambil daftar kehadiran (JOIN LENGKAP)
$sqlKehadiran = "
    SELECT k.*, s.namasiswa, s.NIS, st.nama_status, u.namauser
    FROM kehadiran k
    LEFT JOIN siswa s ON k.idsiswa = s.idsiswa
    LEFT JOIN status_absen st ON k.id_status = st.id_status
    LEFT JOIN user u ON k.iduser = u.iduser
    ORDER BY k.tanggal DESC, k.idkehadiran DESC
";
$hasilKehadiran = mysqli_query($koneksi, $sqlKehadiran);
?>

<div class="content-wrapper p-3">
    <section class="content">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-4">
                    <div class="card card-success">
                        <div class="card-header bg-gradient-success">
                            <h3 class="card-title">
                                <i class="fas fa-user-check"></i> Form Tambah Kehadiran
                            </h3>
                        </div>

                        <form action="views/user/kehadiran/proseskehadiran.php" method="POST" enctype="multipart/form-data">
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Nama Siswa</label>
                                    <select name="idsiswa" class="form-control" required>
                                        <option value="">-- Pilih Siswa --</option>
                                        <?php while ($s = mysqli_fetch_assoc($hasilSiswa)) : ?>
                                        <option value="<?= $s['idsiswa']; ?>">
                                            <?= $s['namasiswa'] . " (" . $s['NIS'] . ")"; ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Status Kehadiran</label>
                                    <select name="id_status" class="form-control" required>
                                        <option value="">-- Pilih Status --</option>
                                        <?php while ($st = mysqli_fetch_assoc($hasilStatus)) : ?>
                                        <option value="<?= $st['id_status']; ?>">
                                            <?= $st['nama_status']; ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Input Oleh (User)</label>
                                    <select name="iduser_manual" class="form-control" required>
                                        <option value="">-- Pilih User --</option>
                                        <?php while ($u = mysqli_fetch_assoc($hasilUser)) : ?>
                                        <option value="<?= $u['iduser']; ?>">
                                            <?= $u['namauser'] . " (" . ucfirst($u['role']) . ")"; ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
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
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <h5 class="m-0">Daftar Kehadiran</h5>

                            <a href="dashboard.php?hal=kehadiran/daftarkehadiran"
                                class="btn btn-light btn-sm text-primary fw-bold" style="font-size: 1rem;">
                                <i class="fa fa-sync"></i> Refresh
                            </a>
                        </div>

                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-striped align-middle mb-0">
                                <thead class="text-center bg-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Siswa</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Input Oleh</th>
                                        <th style="width: 15%">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php $no = 1; while ($k = mysqli_fetch_assoc($hasilKehadiran)) : ?>
                                    <tr>
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td><?= $k['namasiswa'] . " (" . $k['NIS'] . ")"; ?></td>
                                        <td><?= $k['tanggal']; ?></td>
                                        <td><?= $k['nama_status']; ?></td>
                                        <td><?= $k['namauser'] ?: "-"; ?></td>

                                        <td class="text-center">
                                            <a href="dashboard.php?hal=kehadiran/editkehadiran&id=<?= $k['idkehadiran']; ?>"
                                                class="btn btn-warning btn-sm">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="views/user/kehadiran/proseskehadiran.php?aksi=hapus&id=<?= $k['idkehadiran']; ?>"
                                                onclick="return confirm('Hapus data kehadiran ini?')"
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

<style>
    .content-wrapper { background-color:#f4f6f9; min-height:100vh; }
    .card { border-radius:0.5rem; }
    .card-title { font-weight:bold; }

    @media(max-width:768px){
        .col-md-4,.col-md-8{ max-width:100%; flex:100%; }
        table th, table td{ font-size:0.85rem; }
    }
</style>