<?php 
require_once 'auth.php';
include 'header.php'; 
?>

<h2 style="margin-bottom: 20px; color: var(--neon-pink);">Dashboard utama</h2>

<div class="metro-grid">
    <a href="mahasiswa.php" class="tile tile-pink">
        Manajemen Mahasiswa
    </a>
    <a href="matakuliah.php" class="tile tile-cyan">
        Manajemen Mata Kuliah
    </a>
    <a href="input_nilai.php" class="tile tile-purple">
        Input Nilai & Hitung IPK
    </a>
    <a href="cetak_khs.php" class="tile tile-yellow">
        Cetak Laporan / KHS
    </a>
</div>

<?php include 'footer.php'; ?>
