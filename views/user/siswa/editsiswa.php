<?php
// ===============================================
// File: views/user/siswa/editsiswa.php
// Deskripsi: Form Edit Siswa
// ===============================================

require_once dirname(__DIR__,3) . '/includes/ceksession.php';
require_once dirname(__DIR__,3) . '/includes/koneksi.php';

if(!isset($_GET['id'])){
    header("Location: ../../../dashboard.php?hal=siswa/daftarsiswa&pesan=invalid");
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM siswa WHERE idsiswa=$id LIMIT 1";
$hasil = mysqli_query($koneksi,$sql);
$data = mysqli_fetch_assoc($hasil);

if(!$data){
    header("Location: ../../../dashboard.php?hal=siswa/daftarsiswa&pesan=notfound");
    exit;
}

$foto = !empty($data['fotosiswa']) ? $data['fotosiswa'] : 'default.png';

// Ambil daftar kelas
$hasilKelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY namakelas ASC");
?>

<div class="content-wrapper p-3">
    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card card-primary shadow-sm">
                        <div class="card-header bg-gradient-primary">
                            <h3 class="card-title"><i class="fas fa-edit"></i> Edit Siswa</h3>
                        </div>
                        <form action="views/user/siswa/prosessiswa.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="idsiswa" value="<?= $data['idsiswa']; ?>">
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Kelas</label>
                                    <select name="idkelas" class="form-control" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        <?php while($k = mysqli_fetch_assoc($hasilKelas)): ?>
                                        <option value="<?= $k['idkelas']; ?>" <?= $k['idkelas']==$data['idkelas']?'selected':''; ?>>
                                            <?= htmlspecialchars($k['namakelas']); ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>NIS</label>
                                    <input type="text" name="NIS" class="form-control" value="<?= htmlspecialchars($data['NIS']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Nama Siswa</label>
                                    <input type="text" name="namasiswa" class="form-control" value="<?= htmlspecialchars($data['namasiswa']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($data['username']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Password (Kosongkan jika tidak diganti)</label>
                                    <input type="password" name="password" class="form-control" placeholder="Password baru">
                                </div>
                                <div class="form-group">
                                    <label>Foto Siswa Saat Ini</label><br>
                                    <img src="uploads/siswa/<?= htmlspecialchars($foto); ?>" style="width:80px;height:80px;border-radius:6px;object-fit:cover;">
                                </div>
                                <div class="form-group">
                                    <label>Ganti Foto (Opsional)</label>
                                    <input type="file" name="fotosiswa" class="form-control-file">
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <a href="dashboard.php?hal=siswa/daftarsiswa" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                <button type="submit" name="aksi" value="edit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
