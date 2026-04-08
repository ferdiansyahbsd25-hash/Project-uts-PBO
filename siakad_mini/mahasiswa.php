<?php 
require_once 'auth.php';
require_once 'Classes/DataManager.php';
$dm = new DataManager();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $mhs = new Mahasiswa($_POST['nim'], $_POST['nama'], $_POST['jurusan']);
        $dm->addMahasiswa($mhs);
    }
}

$mahasiswaList = $dm->getMahasiswaList();

include 'header.php'; 
?>

<h2 style="margin-bottom: 20px; color: var(--neon-cyan);">Manajemen Mahasiswa</h2>

<div class="card-form">
    <h3>Tambah Mahasiswa Baru</h3><br>
    <form method="POST" action="">
        <input type="hidden" name="action" value="add">
        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Nama Mahasiswa</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Jurusan</label>
            <input type="text" name="jurusan" class="form-control" required>
        </div>
        <button type="submit" class="btn">Simpan Data</button>
    </form>
</div>

<h3>Data Mahasiswa</h3>
<table class="retro-table">
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Role (Abstract Test)</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($mahasiswaList as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m->getId()) ?></td>
            <td><?= htmlspecialchars($m->getNama()) ?></td>
            <td><?= htmlspecialchars($m->getJurusan()) ?></td>
            <td><?= htmlspecialchars($m->getRole()) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($mahasiswaList)): ?>
        <tr><td colspan="4" style="text-align:center;">Belum ada data mahasiswa</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
