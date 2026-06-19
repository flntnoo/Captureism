<?php
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$message = $_GET['message'] ?? '';
$messageType = $_GET['type'] ?? 'success';

$totalStmt = $pdo->query('SELECT COUNT(*) AS total_photos FROM photos');
$totalPhotos = (int) $totalStmt->fetch()['total_photos'];

$photoStmt = $pdo->query(
    'SELECT photos.id, photos.user_name, photos.photo_path, photos.created_at, frames.frame_name
     FROM photos
     JOIN frames ON photos.frame_id = frames.id
     ORDER BY photos.created_at DESC'
);
$photos = $photoStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Captureism</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <nav class="navbar container" aria-label="Navigasi admin">
            <a class="brand" href="../index.php">Captureism</a>
            <div class="nav-links">
                <a href="../index.php">Home</a>
                <a href="../gallery.php">Gallery</a>
                <a class="active" href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            </div>
        </nav>
    </header>

    <main class="container page-shell">
        <section class="dashboard-heading">
            <div>
                <p class="eyebrow">Admin Dashboard</p>
                <h1>Kelola Foto</h1>
                <p>Login sebagai <?php echo htmlspecialchars($_SESSION['admin_username'], ENT_QUOTES, 'UTF-8'); ?>.</p>
            </div>
            <a class="btn btn-secondary" href="logout.php">Logout</a>
        </section>

        <?php if ($message !== ''): ?>
            <div class="alert <?php echo $messageType === 'error' ? 'alert-error' : 'alert-success'; ?>" role="alert">
                <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <section class="stat-card" aria-label="Total foto">
            <span>Total Foto</span>
            <strong><?php echo $totalPhotos; ?></strong>
        </section>

        <?php if (count($photos) === 0): ?>
            <div class="empty-state">Belum ada foto di galeri.</div>
        <?php else: ?>
            <section class="admin-table-wrap" aria-label="Daftar foto admin">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>Frame</th>
                            <th>Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($photos as $photo): ?>
                            <tr>
                                <td><img class="admin-thumb" src="../<?php echo htmlspecialchars($photo['photo_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="Foto <?php echo htmlspecialchars($photo['user_name'], ENT_QUOTES, 'UTF-8'); ?>"></td>
                                <td><?php echo htmlspecialchars($photo['user_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($photo['frame_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo date('d M Y H:i', strtotime($photo['created_at'])); ?></td>
                                <td>
                                    <form method="POST" action="delete_photo.php" onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
                                        <input type="hidden" name="photo_id" value="<?php echo (int) $photo['id']; ?>">
                                        <button class="btn btn-danger btn-small" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>

            <section class="admin-card-list" aria-label="Daftar foto admin mobile">
                <?php foreach ($photos as $photo): ?>
                    <article class="admin-photo-card">
                        <img src="../<?php echo htmlspecialchars($photo['photo_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="Foto <?php echo htmlspecialchars($photo['user_name'], ENT_QUOTES, 'UTF-8'); ?>">
                        <div>
                            <h2><?php echo htmlspecialchars($photo['user_name'], ENT_QUOTES, 'UTF-8'); ?></h2>
                            <p>Frame: <?php echo htmlspecialchars($photo['frame_name'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <time datetime="<?php echo htmlspecialchars($photo['created_at'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo date('d M Y H:i', strtotime($photo['created_at'])); ?>
                            </time>
                            <form method="POST" action="delete_photo.php" onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
                                <input type="hidden" name="photo_id" value="<?php echo (int) $photo['id']; ?>">
                                <button class="btn btn-danger full-width" type="submit">Hapus</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
