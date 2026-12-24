<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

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

$uploadDir = __DIR__ . '/setting_img/';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
    http_response_code(500);
    echo json_encode(['error' => 'Gagal membuat folder uploads']);
    exit;
}

// $safeName = bin2hex(random_bytes(8)) . '.' . $ext;
$safeName = $_SESSION["product"] . '.' . $ext;
$targetPath = $uploadDir . $safeName;

if (!move_uploaded_file($_FILES['file_image']['tmp_name'], $targetPath)) {
    http_response_code(500);
    echo json_encode(['error' => 'Gagal memindahkan file']);
    exit;
}
file_get_contents($targetPath);


// ====================SAVE SETTING==================================
    include "connection.php";
    $product= $_POST["iProduct"];
    $stickerColor= $_POST["iStickerColor"];
    $stickerColorTol=(int) $_POST["iStickerColorTol"];
    $stickerAreaInv= $_POST["iStickerAreaInv"];
  
    $refColor=$_POST["iRefColor"];
    $refColorTol= (int) $_POST["iRefColorTol"];
    $refAreaInv=$_POST["iRefAreaInv"];

    $angleTol=(int) $_POST["iAngleTol"];
    $refAngleCompare=$_POST["iRefAngleCompare"];
    $safeName="setting_img/" . $safeName;
    // $imagePath=$_POST['iImagePath'];
    $insertSetting="insert into setting (PRODUCT, 
        STICKER_COLOR, STICKER_COLOR_TOL, STICKER_AREA_INV, 
        REF_COLOR, REF_COLOR_TOL, REF_AREA_INV, 
        ANGLE_TOL, REF_ANGLE_COMPARE, IMAGE_PATH, ACCOUNT) values ('$product',
        '$stickerColor', $stickerColorTol, '$stickerAreaInv', 
        '$refColor', $refColorTol, '$refAreaInv', 
        $angleTol, $refAngleCompare, '$safeName', 'ADMIN')";

    echo "SETTING[13]: " . $insertSetting;
    $conn->query($insertSetting);
    $_SESSION["product"]=$product;

    $_SESSION["sticker-color"]=$stickerColor;
    $_SESSION["sticker-color-tol"]=$stickerColorTol;
    $_SESSION["sticker-area-inv"]=$stickerAreaInv;
   
    $_SESSION["ref-color"]=$refColor;
    $_SESSION["ref-color-tol"]=$refColorTol;
    $_SESSION["ref-area-inv"]=$refAreaInv;
    

    $_SESSION["angle-tol"]=$angleTol;
    $_SESSION["ref-angle-compare"]=$refAngleCompare;

//    echo json_encode([
//     'originalName' => $origName,
//     'savedAs'      => $targetPath,
//     'size'         => $_FILES['file_image']['size'],
// ]);

?>