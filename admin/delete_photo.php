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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php?type=error&message=' . urlencode('Method not allowed.'));
    exit;
}

$photoId = filter_input(INPUT_POST, 'photo_id', FILTER_VALIDATE_INT);
if (!$photoId) {
    header('Location: dashboard.php?type=error&message=' . urlencode('Foto tidak ditemukan.'));
    exit;
}

$stmt = $pdo->prepare('SELECT id, photo_path FROM photos WHERE id = ?');
$stmt->execute([$photoId]);
$photo = $stmt->fetch();

if (!$photo) {
    header('Location: dashboard.php?type=error&message=' . urlencode('Foto tidak ditemukan.'));
    exit;
}

$safeRelativePath = ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $photo['photo_path']), DIRECTORY_SEPARATOR);
$fullPath = realpath(__DIR__ . '/../' . $safeRelativePath);
$uploadRoot = realpath(__DIR__ . '/../uploads/photos');

try {
    $deleteStmt = $pdo->prepare('DELETE FROM photos WHERE id = ?');
    $deleteStmt->execute([$photoId]);
} catch (Throwable $e) {
    header('Location: dashboard.php?type=error&message=' . urlencode('Foto gagal dihapus.'));
    exit;
}

$message = 'Foto berhasil dihapus.';
$messageType = 'success';

if ($uploadRoot && $fullPath && strpos($fullPath, $uploadRoot . DIRECTORY_SEPARATOR) === 0 && is_file($fullPath)) {
    if (!unlink($fullPath)) {
        $message = 'Data foto berhasil dihapus, tetapi file foto gagal dihapus.';
        $messageType = 'error';
    }
} else {
    $message = 'Data foto berhasil dihapus, tetapi file foto tidak ditemukan.';
}

header('Location: dashboard.php?type=' . $messageType . '&message=' . urlencode($message));
exit;
?>
