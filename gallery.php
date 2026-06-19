<?php
require_once __DIR__ . '/config/database.php';

$stmt = $pdo->query(
    'SELECT photos.id, photos.user_name, photos.photo_path, photos.created_at, frames.frame_name, frames.frame_file
     FROM photos
     JOIN frames ON photos.frame_id = frames.id
     ORDER BY photos.created_at DESC'
);
$photos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Captureism</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <nav class="navbar container" aria-label="Navigasi utama">
            <a class="brand" href="index.php">Captureism</a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="photobooth.php">Photobooth</a>
                <a class="active" href="gallery.php">Gallery</a>
                <a href="admin/login.php">Admin</a>
            </div>
        </nav>
    </header>

    <main class="container page-shell">
        <section class="page-heading">
            <p class="eyebrow">Saved Moments</p>
            <h1>Gallery</h1>
            <p>Foto terbaru tampil lebih dulu, lengkap dengan nama dan frame yang dipakai.</p>
        </section>

        <?php if (count($photos) === 0): ?>
            <div class="empty-state">Belum ada foto di galeri.</div>
        <?php else: ?>
            <section class="gallery-grid" aria-label="Galeri foto">
                <?php foreach ($photos as $photo): ?>
                    <article class="gallery-card">
                        <img src="<?php echo htmlspecialchars($photo['photo_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="Foto milik <?php echo htmlspecialchars($photo['user_name'], ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="card-body">
                            <h2><?php echo htmlspecialchars($photo['user_name'], ENT_QUOTES, 'UTF-8'); ?></h2>
                            <p>Frame: <?php echo htmlspecialchars($photo['frame_name'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <time datetime="<?php echo htmlspecialchars($photo['created_at'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo date('d M Y H:i', strtotime($photo['created_at'])); ?>
                            </time>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
