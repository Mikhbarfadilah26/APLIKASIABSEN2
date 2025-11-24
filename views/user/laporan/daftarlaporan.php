<?php
// ============================================================
// 📄 FILE: views/user/laporan/daftarlaporan.php
// 🎯 Laporan Absensi + Filter + Print
// ============================================================

require_once __DIR__ . '/../../../includes/koneksi.php';
require_once __DIR__ . '/../../../includes/ceksession.php';

// ============================================================
// Ambil data filter
// ============================================================
$tgl_mulai   = $_GET['tgl_mulai']   ?? '';
$tgl_selesai = $_GET['tgl_selesai'] ?? '';
$idkelas     = $_GET['idkelas']     ?? '';
$status      = $_GET['status']      ?? '';
?>

<div class="content-wrapper p-3">
  <section class="content-header">
    <h1 class="mb-3"><i class="fas fa-clipboard-list"></i> Laporan Absensi Siswa</h1>
  </section>

  <section class="content">
    <div class="card shadow">
      <div class="card-body">

        <!-- 🔍 Form Filter -->
        <form method="GET" class="form-inline mb-3">
          <input type="hidden" name="hal" value="laporan/daftarlaporan">

          <label class="mr-2">Tanggal Mulai</label>
          <input type="date" name="tgl_mulai" class="form-control mr-3"
                 value="<?= htmlspecialchars($tgl_mulai) ?>">

          <label class="mr-2">Tanggal Selesai</label>
          <input type="date" name="tgl_selesai" class="form-control mr-3"
                 value="<?= htmlspecialchars($tgl_selesai) ?>">

          <label class="mr-2">Kelas</label>
          <select name="idkelas" class="form-control mr-3">
            <option value="">Semua Kelas</option>
            <?php
            $kelas_q = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY namakelas ASC");
            while ($k = mysqli_fetch_assoc($kelas_q)) {
                $sel = ($idkelas == $k['idkelas']) ? "selected" : "";
                echo "<option value='{$k['idkelas']}' $sel>{$k['namakelas']}</option>";
            }
            ?>
          </select>

          <label class="mr-2">Status</label>
          <select name="status" class="form-control mr-3">
            <option value="">Semua</option>
            <?php
            $status_q = mysqli_query($koneksi, "SELECT * FROM status_absen ORDER BY id_status ASC");
            while ($s = mysqli_fetch_assoc($status_q)) {
                $sel = ($status == $s['id_status']) ? "selected" : "";
                echo "<option value='{$s['id_status']}' $sel>{$s['nama_status']}</option>";
            }
            ?>
          </select>

          <button type="submit" class="btn btn-primary">
            <i class="fas fa-filter"></i> Filter
          </button>

          <a href="dashboard.php?hal=laporan/daftarlaporan" class="btn btn-secondary ml-2">
            <i class="fas fa-sync"></i> Reset
          </a>

          <!-- PRINT -->
          <a href="views/user/laporan/print.php
             ?tgl_mulai=<?= $tgl_mulai ?>
             &tgl_selesai=<?= $tgl_selesai ?>
             &idkelas=<?= $idkelas ?>
             &status=<?= $status ?>"
             target="_blank"
             class="btn btn-info ml-3">
            <i class="fas fa-print"></i> Print
          </a>

        </form>

        <!-- 📋 Tabel Data -->
        <div class="table-responsive mt-3">
          <table id="absensiTable" class="table table-bordered table-striped">
            <thead class="bg-primary text-white">
              <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Status Kehadiran</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;

            $query = "
              SELECT 
                s.namasiswa,
                k.namakelas,
                a.tanggal,
                ab.jammasuk,
                ab.jamkeluar,
                sa.nama_status
              FROM kehadiran a
              JOIN siswa s ON a.idsiswa = s.idsiswa
              JOIN kelas k ON s.idkelas = k.idkelas
              LEFT JOIN absen ab ON a.idkehadiran = ab.idabsen
              JOIN status_absen sa ON a.id_status = sa.id_status
              WHERE 1=1
            ";

            if ($tgl_mulai && $tgl_selesai) {
              $query .= " AND a.tanggal BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
            }
            if ($idkelas) {
              $query .= " AND k.idkelas = '$idkelas'";
            }
            if ($status) {
              $query .= " AND a.id_status = '$status'";
            }

            $query .= " ORDER BY a.tanggal DESC";

            $result = mysqli_query($koneksi, $query);

            if ($result && mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['namasiswa']}</td>
                        <td>{$row['namakelas']}</td>
                        <td>{$row['tanggal']}</td>
                        <td>" . ($row['jammasuk'] ?? '-') . "</td>
                        <td>" . ($row['jamkeluar'] ?? '-') . "</td>
                        <td>{$row['nama_status']}</td>
                      </tr>";
                $no++;
              }
            } else {
              echo "<tr><td colspan='7' class='text-center text-muted'>Data tidak ditemukan</td></tr>";
            }
            ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </section>
</div>

<!-- DataTables -->
<script>
$(document).ready(function() {
  $('#absensiTable').DataTable({
    order: [[3, 'desc']],
    pageLength: 10,
    language: {
      search: "Cari:",
      lengthMenu: "Tampilkan _MENU_ data",
      zeroRecords: "Tidak ada data",
      info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
      infoEmpty: "Tidak ada data",
      infoFiltered: "(difilter dari _MAX_ total data)"
    }
  });
});
</script>
