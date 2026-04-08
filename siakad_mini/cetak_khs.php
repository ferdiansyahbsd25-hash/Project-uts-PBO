<?php 
require_once 'auth.php';
require_once 'Classes/DataManager.php';
$dm = new DataManager();

$mahasiswaList = $dm->getMahasiswaList();
$selectedMhs = null;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['nim'])) {
    $selectedMhs = $dm->getMahasiswa($_GET['nim']);
}

include 'header.php'; 
?>

<h2 style="margin-bottom: 20px; color: var(--neon-yellow);">Cetak Laporan / KHS</h2>

<div class="card-form" style="border-color: var(--neon-yellow); box-shadow: 6px 6px 0 var(--neon-pink);">
    <h3>Pilih Mahasiswa</h3><br>
    <form method="GET" action="">
        <div class="form-group">
            <label style="color: var(--neon-yellow);">Pilih Mahasiswa untuk melihat KHS</label>
            <select name="nim" class="form-control" required>
                <option value="">-- Pilih Mahasiswa --</option>
                <?php foreach($mahasiswaList as $m): ?>
                    <option value="<?= htmlspecialchars($m->getId()) ?>" <?= (isset($_GET['nim']) && $_GET['nim'] == $m->getId()) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m->getId()) ?> - <?= htmlspecialchars($m->getNama()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn" style="background-color: var(--neon-yellow); color: var(--bg-dark);">Tampilkan KHS</button>
    </form>
</div>

<?php if ($selectedMhs): ?>
    <!-- Testing Interface and Polymorphism -->
    <div style="margin-top: 40px;">
        <h2 style="color: var(--neon-cyan); margin-bottom: 20px;">Hasil Cetak (Polymorphism)</h2>
        <?php
            // Karena method cetak() menerapkan interface CetakLaporan,  
            // output HTML langsung di-generate oleh objek
            echo $selectedMhs->cetak(); 
        ?>
    </div>
<?php elseif(isset($_GET['nim'])): ?>
    <div style="color: var(--neon-pink);">Mahasiswa tidak ditemukan.</div>
<?php endif; ?>

<!-- Test Dosen Polymorphism (Opsional/Demo tambahan untuk melihat OOP Polimorfisme) -->
<div style="margin-top: 50px; padding-top: 50px; border-top: 1px dashed var(--retro-green);">
    <h3 style="color: var(--text-light); margin-bottom: 20px;">Demonstrasi Polimorfisme (Dosen)</h3>
    <?php
        // Demonstrasi Polymorphism: membuat on-the-fly objek dosen dan memanggil cetak()
        $dosenDemo = new Dosen("NIDN123", "Dr. Eka Yuniar, S.Kom., MMSI", "Pemrograman Berorientasi Object");
        echo $dosenDemo->cetak();
    ?>
</div>

<?php include 'footer.php'; ?>
