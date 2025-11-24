<?php
require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

$id = intval($_GET['id'] ?? 0);

// Ambil data utama
$sql = "
    SELECT k.*, s.namasiswa, s.NIS 
    FROM kehadiran k
    LEFT JOIN siswa s ON k.idsiswa = s.idsiswa
    WHERE k.idkehadiran = $id
";
$q = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan');window.location='dashboard.php?hal=kehadiran/daftarkehadiran';</script>";
    exit;
}

// Ambil status
$sqlStatus = "SELECT * FROM status_absen ORDER BY nama_status ASC";
$hasilStatus = mysqli_query($koneksi, $sqlStatus);
?>

<div class="content-wrapper p-3">
    <section class="content">
        <div class="card shadow-sm">
            <div class="card-header bg-warning">
                <h4 class="mb-0">
                    <i class="fa fa-edit"></i> Edit Kehadiran
                </h4>
            </div>

            <form action="views/user/kehadiran/proseskehadiran.php" method="POST">
                <div class="card-body">

                    <input type="hidden" name="idkehadiran" value="<?= $data['idkehadiran']; ?>">

                    <div class="form-group">
                        <label>Siswa</label>
                        <input type="text" class="form-control" value="<?= $data['namasiswa'] . ' (' . $data['NIS'] . ')' ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" value="<?= $data['tanggal']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Status Kehadiran</label>
                        <select name="id_status" class="form-control" required>
                            <?php while ($st = mysqli_fetch_assoc($hasilStatus)) : ?>
                            <option value="<?= $st['id_status']; ?>" 
                                <?= $data['id_status'] == $st['id_status'] ? 'selected' : ''; ?>>
                                <?= $st['nama_status']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                </div>

                <div class="card-footer text-right">
                    <a href="dashboard.php?hal=kehadiran/daftarkehadiran" class="btn btn-secondary btn-sm">Kembali</a>
                    <button type="submit" name="aksi" value="edit" class="btn btn-warning btn-sm">
                        <i class="fa fa-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>