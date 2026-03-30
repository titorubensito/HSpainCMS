<?php
// require_once 'config.php'; // Comentado para bypass
// require_once 'session.php'; // Comentado para bypass

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// BYPASS TEMPORAL PARA TESTEO: Ignoramos la sesión
/*
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'No autorizado']);
    exit;
}
*/

if (!isset($_FILES['banner'])) {
    echo json_encode(['error' => 'No se ha seleccionado archivo']);
    exit;
}

$file = $_FILES['banner'];
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
$maxSize = 5 * 1024 * 1024; // 5MB

if (!in_array($file['type'], $allowedTypes)) {
    echo json_encode(['error' => 'Formato no soportado: ' . $file['type']]);
    exit;
}

$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
// Nombre único basado en el tiempo para el test
$newName = 'banner_test_' . time() . '.' . $ext;
$targetDir = '../assets/images/banners/uploads/';

if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

$targetPath = $targetDir . $newName;

if (move_uploaded_file($file['tmp_name'], $targetPath)) {
    // URL sin el prefijo de la carpeta porque tu Apache ya apunta ahí
    $url = 'http://localhost/assets/images/banners/uploads/' . $newName;
    echo json_encode(['url' => $url]);
} else {
    echo json_encode(['error' => 'Error al mover el archivo a: ' . $targetPath]);
}
?>
