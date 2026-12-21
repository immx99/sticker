<?php
    session_start();
    include "connection.php";
    $product= $_POST["selProduct"];
    $stickerColor= $_POST["iStickerColor"];
    $stickerColorTol=(int) $_POST["iStickerColorTol"];
    $stickerAreaInv= $_POST["iStickerAreaInv"];
    $stickerAreaPos= $_POST["selStickerAreaPos"];

    $refColor=$_POST["iRefColor"];
    $refColorTol= (int) $_POST["iRefColorTol"];
    $refAreaInv=$_POST["iRefAreaInv"];
    $refAreaPos=$_POST["selRefAreaPos"];

    $angleTol=(int) $_POST["iAngleTol"];
    $refAngleCompare=$_POST["selRefAngleCompare"];
    $insertSetting="insert into setting (PRODUCT, 
        STICKER_COLOR, STICKER_COLOR_TOL, STICKER_AREA_INV, STICKER_AREA_POS,
        REF_COLOR, REF_COLOR_TOL, REF_AREA_INV, REF_AREA_POS,
        ANGLE_TOL, REF_ANGLE_COMPARE, ACCOUNT) values ('$product',
        '$stickerColor', $stickerColorTol, '$stickerAreaInv', '$stickerAreaPos', 
        '$refColor', $refColorTol, '$refAreaInv', '$refAreaPos',
        $angleTol, $refAngleCompare, 'ADMIN')";

    echo "SETTING[13]: " . $insertSetting;
    $conn->query($insertSetting);
    $_SESSION["product"]=$product;

    $_SESSION["sticker-color"]=$stickerColor;
    $_SESSION["sticker-color-tol"]=$stickerColorTol;
    $_SESSION["sticker-area-inv"]=$stickerAreaInv;
    $_SESSION["sticker-area-pos"]=$stickerAreaPos;

    $_SESSION["ref-color"]=$refColor;
    $_SESSION["ref-color-tol"]=$refColorTol;
    $_SESSION["ref-area-inv"]=$refAreaInv;
    $_SESSION["ref-area-pos"]=$refAreaPos;

    $_SESSION["angle-tol"]=$angleTol;
    $_SESSION["ref-angle-compare"]=$refAngleCompare;
   
?>