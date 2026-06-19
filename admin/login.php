<?php
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
require_once __DIR__ . '/../config/database.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $loginError = $username === '' ? 'Username wajib diisi.' : 'Password wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: dashboard.php');
            exit;
        }

        $loginError = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Captureism</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <nav class="navbar container" aria-label="Navigasi admin">
            <a class="brand" href="../index.php">Captureism</a>
            <div class="nav-links">
                <a href="../index.php">Home</a>
                <a href="../photobooth.php">Photobooth</a>
                <a href="../gallery.php">Gallery</a>
                <a class="active" href="login.php">Admin</a>
            </div>
        </nav>
    </header>

    <main class="container auth-shell">
        <section class="auth-card">
            <p class="eyebrow">Admin Area</p>
            <h1>Login Admin</h1>
            <p class="muted">Masuk untuk melihat dan menghapus foto yang tersimpan.</p>

            <?php if ($loginError !== ''): ?>
                <div class="alert alert-error" role="alert"><?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php" class="stacked-form">
                <label class="form-label" for="username">Username</label>
                <input id="username" class="form-input" name="username" type="text" autocomplete="username" required>

                <label class="form-label" for="password">Password</label>
                <input id="password" class="form-input" name="password" type="password" autocomplete="current-password" required>

                <button class="btn btn-primary full-width" type="submit">Login</button>
            </form>
        </section>
    </main>
</body>
</html>
