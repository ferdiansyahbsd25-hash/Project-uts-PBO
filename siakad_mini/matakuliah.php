<?php 
require_once 'auth.php';
require_once 'Classes/DataManager.php';
$dm = new DataManager();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $kode = $_POST['kode'];
        $nama = $_POST['nama'];
        $sks = $_POST['sks'];
        $dosen = $_POST['dosen'];
        
        $mk = new MataKuliah($kode, $nama, $sks, $dosen);
        $dm->addMataKuliah($mk);
    }
}

$mkList = $dm->getMataKuliahList();

include 'header.php'; 
?>

<h2 style="margin-bottom: 20px; color: var(--neon-purple);">Manajemen Mata Kuliah</h2>

<div class="card-form" style="border-color: var(--neon-purple); box-shadow: 6px 6px 0 var(--neon-cyan);">
    <h3>Tambah Mata Kuliah Baru</h3><br>
    <form method="POST" action="">
        <input type="hidden" name="action" value="add">
        <div class="form-group">
            <label style="color: var(--neon-purple);">Kode MK</label>
            <input type="text" name="kode" class="form-control" required>
        </div>
        <div class="form-group">
            <label style="color: var(--neon-purple);">Nama Mata Kuliah</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="form-group">
            <label style="color: var(--neon-purple);">SKS</label>
            <input type="number" name="sks" class="form-control" required min="1" max="6">
        </div>
        <div class="form-group">
            <label style="color: var(--neon-purple);">Dosen Pengampu</label>
            <input type="text" name="dosen" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-cyan">Simpan Data</button>
    </form>
</div>

<h3>Daftar Mata Kuliah</h3>
<table class="retro-table">
    <thead>
        <tr>
            <th>Kode</th>
            <th>Mata Kuliah</th>
            <th>SKS</th>
            <th>Dosen Pengampu</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($mkList as $mk): ?>
        <tr>
            <td><?= htmlspecialchars($mk->getKode()) ?></td>
            <td><?= htmlspecialchars($mk->getNama()) ?></td>
            <td><?= htmlspecialchars($mk->getSks()) ?></td>
            <td><?= htmlspecialchars($mk->getDosenPengampu()) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($mkList)): ?>
        <tr><td colspan="4" style="text-align:center;">Belum ada data mata kuliah</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
