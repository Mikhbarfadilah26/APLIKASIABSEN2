<?php
require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

// Feedback
$pesan = '';
if(isset($_GET['pesan'])){
    $p = $_GET['pesan'];
    if($p=='tambah-ok') $pesan = '<div class="alert alert-success">✅ Data absen berhasil ditambahkan!</div>';
    elseif($p=='edit-ok') $pesan = '<div class="alert alert-success">✅ Data absen berhasil diubah!</div>';
    elseif($p=='hapus-ok') $pesan = '<div class="alert alert-success">✅ Data absen berhasil dihapus!</div>';
    else $pesan = '<div class="alert alert-danger">❌ Gagal memproses data!</div>';
}

// Ambil data dropdown
$hasilSiswa = mysqli_query($koneksi, "SELECT idsiswa, namasiswa FROM siswa ORDER BY namasiswa ASC");
$hasilStatus = mysqli_query($koneksi, "SELECT id_status, nama_status FROM status_absen ORDER BY nama_status ASC");
$hasilPola = mysqli_query($koneksi, "SELECT idpola, nama_pola FROM polajadwal ORDER BY nama_pola ASC");

// Ambil daftar absen
$sql = "SELECT a.*, s.namasiswa, st.nama_status, p.nama_pola
        FROM absen a
        LEFT JOIN siswa s ON a.idsiswa = s.idsiswa
        LEFT JOIN status_absen st ON a.id_status = st.id_status
        LEFT JOIN polajadwal p ON a.id_pola = p.idpola
        ORDER BY a.idabsen DESC";
$hasilAbsen = mysqli_query($koneksi, $sql);
?>

<div class="content-wrapper p-3">
<section class="content">
<div class="container-fluid">
    <?= $pesan; ?>

    <div class="row">
        <!-- Form Tambah -->
        <div class="col-md-4">
            <div class="card card-success">
                <div class="card-header bg-success">
                    <h3 class="card-title">Form Tambah Absen</h3>
                </div>
                <form action="views/user/absen/prosesabsen.php" method="POST" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="form-group">
                            <label>Siswa</label>
                            <select name="idsiswa" class="form-control" required>
                                <option value="">-- Pilih Siswa --</option>
                                <?php while($s = mysqli_fetch_assoc($hasilSiswa)): ?>
                                <option value="<?= $s['idsiswa']; ?>"><?= htmlspecialchars($s['namasiswa']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Jam Masuk</label>
                            <input type="time" name="jammasuk" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Jam Keluar</label>
                            <input type="time" name="jamkeluar" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="id_status" class="form-control" required>
                                <option value="">-- Pilih Status --</option>
                                <?php while($st = mysqli_fetch_assoc($hasilStatus)): ?>
                                <option value="<?= $st['id_status']; ?>"><?= htmlspecialchars($st['nama_status']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Pola Jadwal</label>
                            <select name="id_pola" class="form-control" required>
                                <option value="">-- Pilih Pola --</option>
                                <?php while($p = mysqli_fetch_assoc($hasilPola)): ?>
                                <option value="<?= $p['idpola']; ?>"><?= htmlspecialchars($p['nama_pola']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <input type="text" name="keterangan" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Bukti (Opsional)</label>
                            <input type="file" name="file_bukti" class="form-control-file">
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" name="aksi" value="tambah" class="btn btn-primary btn-sm">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Daftar Absen -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5>Daftar Absen</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="text-center">
                            <tr>
                                <th>No</th>
                                <th>Siswa</th>
                                <th>Tanggal</th>
                                <th>Jam Masuk</th>
                                <th>Jam Keluar</th>
                                <th>Status</th>
                                <th>Pola</th>
                                <th>Keterangan</th>
                                <th>Bukti</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; while($a=mysqli_fetch_assoc($hasilAbsen)):
                                $file = !empty($a['file_bukti']) ? $a['file_bukti'] : '-';
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= htmlspecialchars($a['namasiswa']); ?></td>
                                <td><?= htmlspecialchars($a['tanggal']); ?></td>
                                <td><?= htmlspecialchars($a['jammasuk']); ?></td>
                                <td><?= htmlspecialchars($a['jamkeluar']); ?></td>
                                <td><?= htmlspecialchars($a['nama_status']); ?></td>
                                <td><?= htmlspecialchars($a['nama_pola']); ?></td>
                                <td><?= htmlspecialchars($a['keterangan']); ?></td>
                                <td><?= $file != '-' ? "<a href='uploads/absen/{$file}' target='_blank'>Lihat</a>" : '-'; ?></td>
                                <td class="text-center">
                                    <a href="dashboard.php?hal=absen/editabsen&id=<?= $a['idabsen']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="views/user/absen/prosesabsen.php?aksi=hapus&id=<?= $a['idabsen']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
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
