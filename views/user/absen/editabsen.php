<?php
// ===============================================
// File: views/user/absen/editabsen.php
// Deskripsi: Form Edit Absen
// ===============================================

require_once dirname(__DIR__,3).'/includes/ceksession.php';
require_once dirname(__DIR__,3).'/includes/koneksi.php';

if(!isset($_GET['id'])){
    header("Location: ../../../dashboard.php?hal=absen/daftarabsen&pesan=invalid");
    exit;
}

$idabsen = intval($_GET['id']);

// Ambil data absen
$sql = "SELECT * FROM absen WHERE idabsen=$idabsen LIMIT 1";
$hasil = mysqli_query($koneksi,$sql);
$data = mysqli_fetch_assoc($hasil);
if(!$data){
    header("Location: ../../../dashboard.php?hal=absen/daftarabsen&pesan=notfound");
    exit;
}

// Ambil daftar siswa, status, pola
$hasilSiswa = mysqli_query($koneksi,"SELECT idsiswa, namasiswa FROM siswa ORDER BY namasiswa ASC");
$hasilStatus = mysqli_query($koneksi,"SELECT * FROM status_absen ORDER BY nama_status ASC");
$hasilPola = mysqli_query($koneksi,"SELECT * FROM polajadwal ORDER BY nama_pola ASC");

$fileBukti = !empty($data['file_bukti']) ? $data['file_bukti'] : '';
?>

<div class="content-wrapper p-3">
    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card card-primary shadow-sm">
                        <div class="card-header bg-gradient-primary">
                            <h3 class="card-title"><i class="fas fa-edit"></i> Edit Absen</h3>
                        </div>

                        <form action="views/user/absen/prosesabsen.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="idabsen" value="<?= $data['idabsen']; ?>">
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Siswa</label>
                                    <select name="idsiswa" class="form-control" required>
                                        <?php while($s = mysqli_fetch_assoc($hasilSiswa)): ?>
                                        <option value="<?= $s['idsiswa']; ?>" <?= $s['idsiswa']==$data['idsiswa']?'selected':''; ?>>
                                            <?= htmlspecialchars($s['namasiswa']); ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal']; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Jam Masuk</label>
                                    <input type="time" name="jammasuk" class="form-control" value="<?= $data['jammasuk']; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Jam Keluar</label>
                                    <input type="time" name="jamkeluar" class="form-control" value="<?= $data['jamkeluar']; ?>">
                                </div>

                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="id_status" class="form-control" required>
                                        <?php while($st = mysqli_fetch_assoc($hasilStatus)): ?>
                                        <option value="<?= $st['id_status']; ?>" <?= $st['id_status']==$data['id_status']?'selected':''; ?>>
                                            <?= htmlspecialchars($st['nama_status']); ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Pola Jadwal</label>
                                    <select name="id_pola" class="form-control">
                                        <?php while($p = mysqli_fetch_assoc($hasilPola)): ?>
                                        <option value="<?= $p['id_pola']; ?>" <?= $p['id_pola']==$data['id_pola']?'selected':''; ?>>
                                            <?= htmlspecialchars($p['nama_pola']); ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Keterangan</label>
                                    <textarea name="keterangan" class="form-control"><?= htmlspecialchars($data['keterangan']); ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label>File Bukti Saat Ini</label><br>
                                    <?php if($fileBukti): ?>
                                        <a href="uploads/absen/<?= htmlspecialchars($fileBukti); ?>" target="_blank">Lihat File</a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label>Ganti File Bukti (Opsional)</label>
                                    <input type="file" name="file_bukti" class="form-control-file">
                                </div>

                            </div>

                            <div class="card-footer text-right">
                                <a href="dashboard.php?hal=absen/daftarabsen" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                <button type="submit" name="aksi" value="edit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
