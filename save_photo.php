<?php
header('Content-Type: application/json');
require_once __DIR__ . '/config/database.php';

function respondJson(string $status, string $message, int $httpCode = 200): void
{
    http_response_code($httpCode);
    echo json_encode(['status' => $status, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respondJson('error', 'Method not allowed.', 405);
}

$userName = trim(strip_tags($_POST['user_name'] ?? ''));
$userName = preg_replace('/[\x00-\x1F\x7F]/u', '', $userName);
$frameId = filter_input(INPUT_POST, 'frame_id', FILTER_VALIDATE_INT);
$photoData = $_POST['photo_data'] ?? '';

if ($userName === '' || strlen($userName) > 100) {
    respondJson('error', 'Nama pengguna wajib diisi.');
}

if (!$frameId) {
    respondJson('error', 'Frame yang dipilih tidak valid.');
}

if (!preg_match('/^data:image\/png;base64,/', $photoData)) {
    respondJson('error', 'Silakan ambil foto terlebih dahulu.');
}

$base64 = substr($photoData, strpos($photoData, ',') + 1);
$decodedPhoto = base64_decode($base64, true);
if ($decodedPhoto === false) {
    respondJson('error', 'Foto gagal disimpan. Silakan coba lagi.');
}

$imageInfo = getimagesizefromstring($decodedPhoto);
if ($imageInfo === false || ($imageInfo['mime'] ?? '') !== 'image/png') {
    respondJson('error', 'Silakan ambil foto terlebih dahulu.');
}

if (strlen($decodedPhoto) > 8 * 1024 * 1024) {
    respondJson('error', 'Ukuran foto terlalu besar.');
}

$uploadDir = __DIR__ . '/uploads/photos/';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
    respondJson('error', 'Foto gagal disimpan. Silakan coba lagi.');
}

$fileName = 'photo_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.png';
$filePath = $uploadDir . $fileName;
$publicPath = 'uploads/photos/' . $fileName;

try {
    $frameStmt = $pdo->prepare('SELECT id FROM frames WHERE id = ?');
    $frameStmt->execute([$frameId]);
    if (!$frameStmt->fetch()) {
        respondJson('error', 'Frame yang dipilih tidak valid.');
    }

    if (file_put_contents($filePath, $decodedPhoto, LOCK_EX) === false) {
        respondJson('error', 'Foto gagal disimpan. Silakan coba lagi.');
    }

    $insertStmt = $pdo->prepare('INSERT INTO photos (user_name, photo_path, frame_id) VALUES (?, ?, ?)');
    $insertStmt->execute([$userName, $publicPath, $frameId]);
} catch (Throwable $e) {
    if (is_file($filePath)) {
        unlink($filePath);
    }

    respondJson('error', 'Foto gagal disimpan. Silakan coba lagi.', 500);
}

respondJson('success', 'Foto berhasil disimpan ke galeri.');
?>
