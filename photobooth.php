<?php
require_once __DIR__ . '/config/database.php';

$stmt = $pdo->query('SELECT id, frame_name, frame_file FROM frames ORDER BY id ASC');
$frames = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photobooth - Captureism</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <nav class="navbar container" aria-label="Navigasi utama">
            <a class="brand" href="index.php">Captureism</a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a class="active" href="photobooth.php">Photobooth</a>
                <a href="gallery.php">Gallery</a>
                <a href="admin/login.php">Admin</a>
            </div>
        </nav>
    </header>

    <main class="container page-shell">
        <section class="page-heading">
            <p class="eyebrow">Camera Session</p>
            <h1>Photobooth</h1>
            <p>Ambil foto, pilih frame PNG transparan, lalu simpan ke galeri.</p>
        </section>

        <div id="alertMessage" class="alert hidden" role="status" aria-live="polite"></div>

        <form id="photoboothForm" class="photobooth-layout">
            <section class="booth-panel" aria-labelledby="camera-title">
                <div class="panel-header">
                    <h2 id="camera-title">Kamera</h2>
                    <span class="status-pill">Live Preview</span>
                </div>
                <div class="media-frame">
                    <video id="cameraPreview" autoplay playsinline muted></video>
                </div>
                <canvas id="captureCanvas" class="hidden" aria-hidden="true"></canvas>
                <button id="captureButton" class="btn btn-primary full-width" type="button">
                    Ambil Foto
                </button>
            </section>

            <section class="booth-panel" aria-labelledby="preview-title">
                <div class="panel-header">
                    <h2 id="preview-title">Preview Foto</h2>
                    <span class="status-pill">Frame Overlay</span>
                </div>
                <div class="media-frame preview-composite">
                    <img id="photoPreview" class="photo-preview hidden" alt="Preview hasil foto">
                    <img id="framePreview" class="frame-preview hidden" alt="Preview frame terpilih">
                    <p id="previewPlaceholder" class="preview-placeholder">Foto yang diambil akan tampil di sini.</p>
                </div>
                <label class="form-label" for="userName">Nama Pengguna</label>
                <input id="userName" class="form-input" name="user_name" type="text" maxlength="100" placeholder="Masukkan nama kamu" autocomplete="name">
                <button id="saveButton" class="btn btn-secondary full-width" type="submit">
                    Simpan ke Gallery
                </button>
            </section>

            <section class="booth-panel frame-panel" aria-labelledby="frame-title">
                <div class="panel-header">
                    <h2 id="frame-title">Pilih Frame</h2>
                    <span class="status-pill"><?php echo count($frames); ?> Frame</span>
                </div>

                <?php if (count($frames) === 0): ?>
                    <div class="empty-state">Belum ada frame tersedia.</div>
                <?php else: ?>
                    <div class="frame-grid" role="radiogroup" aria-label="Pilihan frame">
                        <?php foreach ($frames as $frame): ?>
                            <label class="frame-option">
                                <input
                                    type="radio"
                                    name="frame_id"
                                    value="<?php echo (int) $frame['id']; ?>"
                                    data-frame-file="<?php echo htmlspecialchars($frame['frame_file'], ENT_QUOTES, 'UTF-8'); ?>"
                                >
                                <span class="frame-thumb">
                                    <img src="<?php echo htmlspecialchars($frame['frame_file'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($frame['frame_name'], ENT_QUOTES, 'UTF-8'); ?>">
                                </span>
                                <span class="frame-name"><?php echo htmlspecialchars($frame['frame_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </form>
    </main>

    <script src="assets/js/photobooth.js"></script>
</body>
</html>
