<?php
   if (session_status() === PHP_SESSION_NONE) { session_start(); }

    include "connection.php";
    $product= $_POST["selProduct"];
    $stickerColor= $_POST["iStickerColor"];
    $stickerColorTol=(int) $_POST["iStickerColorTol"];
    $stickerAreaInv= $_POST["iStickerAreaInv"];
  
    $refColor=$_POST["iRefColor"];
    $refColorTol= (int) $_POST["iRefColorTol"];
    $refAreaInv=$_POST["iRefAreaInv"];

    $angleTol=(int) $_POST["iAngleTol"];
    $refAngleCompare=$_POST["iRefAngleCompare"];
    $image_path=$_POST["iImagePath"];
    $insertSetting="insert into setting (PRODUCT, 
        STICKER_COLOR, STICKER_COLOR_TOL, STICKER_AREA_INV, 
        REF_COLOR, REF_COLOR_TOL, REF_AREA_INV, 
        ANGLE_TOL, REF_ANGLE_COMPARE, IMAGE_PATH, ACCOUNT) values ('$product',
        '$stickerColor', $stickerColorTol, '$stickerAreaInv', 
        '$refColor', $refColorTol, '$refAreaInv', 
        $angleTol, $refAngleCompare, '$imagePath', 'ADMIN')";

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

   
?>