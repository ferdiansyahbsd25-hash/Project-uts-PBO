<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD MINI - Metro Retro</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <h1>SIAKAD MINI</h1>
        <nav>
            <?php if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
            <a href="index.php">Dashboard</a>
            <a href="mahasiswa.php">Mahasiswa</a>
            <a href="matakuliah.php">Mata Kuliah</a>
            <a href="input_nilai.php">Input Nilai</a>
            <a href="cetak_khs.php">Cetak KHS</a>
            <a href="logout.php" style="color: var(--neon-pink); text-shadow: 0 0 5px var(--neon-pink);">Logout</a>
            <?php endif; ?>
        </nav>
    </header>
    <div class="container">
