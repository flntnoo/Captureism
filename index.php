<?php
$currentPage = 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Captureism</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <nav class="navbar container" aria-label="Navigasi utama">
            <a class="brand" href="index.php">Captureism</a>
            <div class="nav-links">
                <a class="active" href="index.php">Home</a>
                <a href="photobooth.php">Photobooth</a>
                <a href="gallery.php">Gallery</a>
                <a href="admin/login.php">Admin</a>
            </div>
        </nav>
    </header>

    <main class="hero-section">
        <section class="container hero-grid">
            <div class="hero-copy">
                <p class="eyebrow">Digital Photobooth</p>
                <h1>Captureism</h1>
                <p class="hero-text">
                    Ambil foto langsung dari kamera browser, pilih frame custom,
                    lalu simpan momen terbaik ke galeri digital.
                </p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="photobooth.php">Mulai Photobooth</a>
                    <a class="btn btn-secondary" href="gallery.php">Lihat Gallery</a>
                </div>
            </div>
            <div class="hero-preview" aria-hidden="true">
                <div class="preview-photo preview-photo-one"></div>
                <div class="preview-photo preview-photo-two"></div>
                <div class="preview-photo preview-photo-three"></div>
            </div>
        </section>
    </main>
</body>
</html>
