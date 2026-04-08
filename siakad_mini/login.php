<?php
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Hardcoded credentials untuk demonstrasi
    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = 'admin';
        header('Location: index.php');
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<?php include 'header.php'; ?>

<div style="display: flex; justify-content: center; align-items: center; min-height: 50vh;">
    <div class="card-form" style="width: 100%; max-width: 400px; text-align: center; border-color: var(--neon-cyan); box-shadow: 6px 6px 0 var(--neon-pink);">
        <h2 style="color: var(--neon-cyan); margin-bottom: 20px;">Sistem Login</h2>
        <?php if ($error): ?>
            <div style="color: var(--neon-pink); margin-bottom: 15px; font-weight: bold; text-shadow: 0 0 5px var(--neon-pink);">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <form method="POST" action="login.php">
            <div class="form-group" style="text-align: left;">
                <label style="color: var(--neon-cyan);">Username</label>
                <input type="text" name="username" class="form-control" required placeholder="admin">
            </div>
            <div class="form-group" style="text-align: left;">
                <label style="color: var(--neon-cyan);">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="admin">
            </div>
            <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">Login</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
