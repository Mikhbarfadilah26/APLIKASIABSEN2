<?php
// ================================================
// File : daftardetilkehadiran.php
// Deskripsi : Daftar Detil Kehadiran
// ================================================

require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

// Ambil ID Absen
$hasilAbsen = mysqli_query($koneksi, "SELECT idabsen FROM absen ORDER BY idabsen DESC");

// Ambil status absen
$hasilStatus = mysqli_query($koneksi, "SELECT id_status, nama_status FROM status_absen ORDER BY nama_status ASC");

// Pesan alert
$pesan = '';
if(isset($_GET['pesan'])){
    $msg = htmlspecialchars($_GET['pesan']);
    if(strpos($msg, 'berhasil') !== false) {
        $pesan = '<div class="alert alert-success">'.$msg.'</div>';
    } else {
        $pesan = '<div class="alert alert-danger">'.$msg.'</div>';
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
                        <div class="card-header bg-success">
                            <h3 class="card-title">Tambah Detil Kehadiran</h3>
                        </div>

                        <form action="views/user/detilkehadiran/prosesdetilkehadiran.php" method="POST" enctype="multipart/form-data">
                            <div class="card-body">

                                <div class="form-group">
                                    <label>ID Absen</label>
                                    <select name="idabsen" class="form-control" required>
                                        <option value="">-- Pilih --</option>
                                        <?php while($a = mysqli_fetch_assoc($hasilAbsen)): ?>
                                            <option value="<?= $a['idabsen']; ?>"><?= $a['idabsen']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Status Kehadiran</label>
                                    <select name="idkehadiran" class="form-control" required>
                                        <option value="">-- Pilih Status --</option>
                                        <?php while($s = mysqli_fetch_assoc($hasilStatus)): ?>
                                            <option value="<?= $s['id_status']; ?>"><?= $s['nama_status']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Waktu Absen</label>
                                    <input type="datetime-local" name="waktuabsen" class="form-control" 
                                        value="<?= date('Y-m-d\TH:i'); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Device</label>
                                    <input type="text" name="device" class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>Foto</label>
                                    <input type="file" name="foto" class="form-control" accept="image/*">
                                </div>

                            </div>

                            <div class="card-footer">
                                <button type="submit" name="aksi" value="tambah" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title">Daftar Detil Kehadiran</h3>
                        </div>

                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="text-center bg-light">
                                    <tr>
                                        <th>No</th>
                                        <th>ID Absen</th>
                                        <th>Status</th>
                                        <th>Waktu</th>
                                        <th>Foto</th>
                                        <th>Device</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $sql = "SELECT d.*, sa.nama_status
                                            FROM detilkehadiran d
                                            LEFT JOIN status_absen sa ON d.idkehadiran = sa.id_status
                                            ORDER BY d.iddetilkehadiran DESC";

                                    $hasil = mysqli_query($koneksi, $sql);

                                    while($d = mysqli_fetch_assoc($hasil)):
                                        $foto = ($d['fotopath'] != '' ? $d['fotopath'] : 'default.png');
                                    ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $d['idabsen']; ?></td>
                                        <td><?= $d['nama_status'] ?? '-'; ?></td>
                                        <td><?= $d['waktuabsen']; ?></td>
                                        <td><img src="uploads/absen/<?= htmlspecialchars($foto); ?>" width="45"></td>
                                        <td><?= $d['device'] ?: '-'; ?></td>
                                        <td class="text-center">
                                            <a href="dashboard.php?hal=detilkehadiran/editdetilkehadiran&id=<?= $d['iddetilkehadiran']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="views/user/detilkehadiran/prosesdetilkehadiran.php?aksi=hapus&id=<?= $d['iddetilkehadiran']; ?>"
                                               onclick="return confirm('Hapus data ini?')"
                                               class="btn btn-danger btn-sm">
                                                Hapus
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