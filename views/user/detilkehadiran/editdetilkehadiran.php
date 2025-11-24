<?php
// ================================================
// File : editdetilkehadiran.php
// ================================================

require_once dirname(__DIR__, 3) . '/includes/ceksession.php';
require_once dirname(__DIR__, 3) . '/includes/koneksi.php';

// Validasi ID
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    echo "<script>
            alert('Data tidak ditemukan');
            window.location='dashboard.php?hal=detilkehadiran/daftardetilkehadiran&pesan=ID tidak valid';
          </script>";
    exit;
}

// Ambil data detil kehadiran
$stmt = $koneksi->prepare("SELECT * FROM detilkehadiran WHERE iddetilkehadiran=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    echo "<script>
            alert('Data tidak ditemukan');
            window.location='dashboard.php?hal=detilkehadiran/daftardetilkehadiran&pesan=Data tidak ditemukan';
          </script>";
    exit;
}

// Ambil status kehadiran
$hasilStatus = mysqli_query($koneksi, "SELECT id_status, nama_status FROM status_absen ORDER BY nama_status ASC");

// Ambil absen (untuk ditampilkan bila perlu)
$hasilAbsen = mysqli_query($koneksi, "SELECT idabsen FROM absen ORDER BY idabsen DESC");
?>

<div class="content-wrapper p-3">
    <section class="content">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-md-6">

                    <div class="card">
                        <div class="card-header bg-warning">
                            <h4 class="m-0">
                                <i class="fa fa-edit"></i> Edit Detil Kehadiran
                            </h4>
                        </div>

                        <form action="views/user/detilkehadiran/prosesdetilkehadiran.php"
                              method="POST" enctype="multipart/form-data">

                            <input type="hidden" name="iddetilkehadiran" value="<?= $data['iddetilkehadiran']; ?>">
                            <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($data['fotopath']); ?>">

                            <div class="card-body">

                                <!-- ID ABSEN -->
                                <div class="form-group mb-2">
                                    <label>ID Absen</label>
                                    <input type="text" class="form-control"
                                           value="<?= $data['idabsen']; ?>" disabled>
                                    <input type="hidden" name="idabsen" value="<?= $data['idabsen']; ?>">
                                </div>

                                <!-- STATUS KEHADIRAN -->
                                <div class="form-group mb-2">
                                    <label>Status Kehadiran</label>
                                    <select name="idkehadiran" class="form-control" required>
                                        <option value="">-- Pilih Status --</option>
                                        <?php while ($s = mysqli_fetch_assoc($hasilStatus)) : ?>
                                            <option value="<?= $s['id_status']; ?>"
                                                <?= $s['id_status'] == $data['idkehadiran'] ? 'selected' : '' ?>>
                                                <?= $s['nama_status']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <!-- WAKTU ABSEN -->
                                <div class="form-group mb-2">
                                    <label>Waktu Absen</label>
                                    <input type="datetime-local" name="waktuabsen" class="form-control"
                                           value="<?= date('Y-m-d\TH:i', strtotime($data['waktuabsen'])); ?>"
                                           required>
                                </div>

                                <!-- DEVICE -->
                                <div class="form-group mb-2">
                                    <label>Device</label>
                                    <input type="text" name="device" class="form-control"
                                           value="<?= htmlspecialchars($data['device']); ?>">
                                </div>

                                <!-- FOTO -->
                                <div class="form-group mb-2">
                                    <label>Foto (opsional)</label><br>

                                    <img src="uploads/absen/<?= htmlspecialchars($data['fotopath']); ?>"
                                         width="80" class="rounded mb-2"><br>

                                    <input type="file" name="foto"
                                           accept="image/*" class="form-control">
                                </div>

                            </div>

                            <div class="card-footer text-right">
                                <a href="dashboard.php?hal=detilkehadiran/daftardetilkehadiran"
                                   class="btn btn-secondary btn-sm">
                                    Kembali
                                </a>

                                <button type="submit" name="aksi" value="edit"
                                        class="btn btn-warning btn-sm">
                                    <i class="fa fa-save"></i> Simpan Perubahan
                                </button>
                            </div>

                        </form>

                    </div>

                </div>
            </div>

        </div>
    </section>
</div>
