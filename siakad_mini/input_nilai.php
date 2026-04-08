<?php 
require_once 'auth.php';
require_once 'Classes/DataManager.php';
$dm = new DataManager();

$mahasiswaList = $dm->getMahasiswaList();
$mkList = $dm->getMataKuliahList();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'input_nilai') {
        $nim = $_POST['nim'];
        $kodeMK = $_POST['kode_mk'];
        $nilaiHuruf = $_POST['nilai_huruf'];
        
        $mhs = $dm->getMahasiswa($nim);
        $mk = $dm->getMataKuliah($kodeMK);
        
        if ($mhs && $mk) {
            $mhs->addNilai($mk->getKode(), $mk->getNama(), $mk->getSks(), $nilaiHuruf);
            $dm->updateMahasiswa($mhs);
            $success = true;
        }
    }
}

include 'header.php'; 
?>

<h2 style="margin-bottom: 20px; color: var(--retro-green);">Input Nilai Mahasiswa</h2>

<?php if(isset($success)): ?>
<div style="background: rgba(57, 255, 20, 0.2); border: 1px solid var(--retro-green); padding: 15px; margin-bottom: 20px; color: var(--retro-green);">
    Berhasil memasukkan nilai!
</div>
<?php endif; ?>

<div class="card-form" style="border-color: var(--retro-green); box-shadow: 6px 6px 0 var(--neon-purple);">
    <h3>Form Input Nilai</h3><br>
    <form method="POST" action="">
        <input type="hidden" name="action" value="input_nilai">
        
        <div class="form-group">
            <label style="color: var(--retro-green);">Pilih Mahasiswa</label>
            <select name="nim" class="form-control" required>
                <option value="">-- Pilih Mahasiswa --</option>
                <?php foreach($mahasiswaList as $m): ?>
                    <option value="<?= htmlspecialchars($m->getId()) ?>"><?= htmlspecialchars($m->getId()) ?> - <?= htmlspecialchars($m->getNama()) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label style="color: var(--retro-green);">Pilih Mata Kuliah</label>
            <select name="kode_mk" class="form-control" required>
                <option value="">-- Pilih Mata Kuliah --</option>
                <?php foreach($mkList as $mk): ?>
                    <option value="<?= htmlspecialchars($mk->getKode()) ?>"><?= htmlspecialchars($mk->getKode()) ?> - <?= htmlspecialchars($mk->getNama()) ?> (<?= htmlspecialchars($mk->getSks()) ?> SKS)</option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label style="color: var(--retro-green);">Nilai (Huruf)</label>
            <select name="nilai_huruf" class="form-control" required>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="D">D</option>
                <option value="E">E</option>
            </select>
        </div>

        <button type="submit" class="btn" style="background-color: var(--retro-green); color: var(--bg-dark);">Simpan Nilai</button>
    </form>
</div>

<?php include 'footer.php'; ?>
