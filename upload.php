<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method tidak diizinkan']);
    exit;
}

if (!isset($_FILES['file_image']) || $_FILES['file_image']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['error' => 'File tidak ditemukan atau gagal diupload']);
    exit;
}

$maxSize = 10 * 1024 * 1024; // 10 MB
if ($_FILES['file_image']['size'] > $maxSize) {
    http_response_code(400);
    echo json_encode(['error' => 'Ukuran file melebihi batas 10 MB']);
    exit;
}

$allowedExt = ['png', 'jpg', 'jpeg', 'webp','zip'];
$origName = $_FILES['file_image']['name'];
$ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

if (!in_array($ext, $allowedExt, true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Ekstensi file tidak diizinkan']);
    exit;
}

$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
    http_response_code(500);
    echo json_encode(['error' => 'Gagal membuat folder uploads']);
    exit;
}

$safeName = bin2hex(random_bytes(8)) . '.' . $ext;
$targetPath = $uploadDir . $safeName;

if (!move_uploaded_file($_FILES['file_image']['tmp_name'], $targetPath)) {
    http_response_code(500);
    echo json_encode(['error' => 'Gagal memindahkan file']);
    exit;
}

$_SESSION["file-image"]= $targetPath . $_FILES['file_image']['tmp_name'];

echo json_encode([
    'originalName' => $origName,
    'savedAs'      => $safeName,
    'size'         => $_FILES['file_image']['size'],
]);


function prompt($prompt_msg)
    {
        echo "<script type='text/javascript'> var answer = prompt('" .
            $prompt_msg .
            "'); </script>";

        $answer =
            "<script type='text/javascript'> document.write(answer); </script>";
    }

?>

