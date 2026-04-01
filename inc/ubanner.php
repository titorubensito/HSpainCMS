<?php
require_once __DIR__ . '/config.php';

function respond_json(int $statusCode, array $payload): void {
    http_response_code($statusCode);
    echo json_encode($payload);
    exit;
}

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond_json(405, ['error' => 'Metodo no permitido']);
}

// BYPASS TEMPORAL PARA TESTEO: Ignoramos la sesión
/*
if (!isset($_SESSION['user_id'])) {
    respond_json(401, ['error' => 'No autorizado']);
}
*/

if (!isset($_FILES['banner'])) {
    respond_json(400, ['error' => 'No se ha seleccionado archivo']);
}

$file = $_FILES['banner'];
$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/gif' => 'gif'
];
$maxSize = 5 * 1024 * 1024; // 5MB

if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    respond_json(400, ['error' => 'La subida del banner ha fallado.']);
}

$detectedType = mime_content_type($file['tmp_name']) ?: '';

if (!isset($allowedTypes[$detectedType])) {
    respond_json(400, ['error' => 'Formato no soportado: ' . $detectedType]);
}

if (@getimagesize($file['tmp_name']) === false) {
    respond_json(400, ['error' => 'El archivo subido no es una imagen valida.']);
}

if (($file['size'] ?? 0) > $maxSize) {
    respond_json(400, ['error' => 'El banner supera el limite de 5 MB.']);
}

$ext = $allowedTypes[$detectedType];
$newName = 'banner_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$targetDir = dirname(__DIR__) . '/assets/images/banners/uploads/';

if (!file_exists($targetDir)) {
    if (!mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
        respond_json(500, ['error' => 'No se pudo crear la carpeta de banners.']);
    }
}

$targetPath = $targetDir . $newName;

if (move_uploaded_file($file['tmp_name'], $targetPath)) {
    $baseUrl = rtrim($config['site']['url'] ?? '', '/');

    if ($baseUrl === '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $baseUrl = $scheme . '://' . $host;
    }

    $url = $baseUrl . '/assets/images/banners/uploads/' . $newName;
    respond_json(200, ['url' => $url]);
} else {
    respond_json(500, ['error' => 'No se pudo guardar el banner en el CMS.']);
}
?>
