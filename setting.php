<?php
    session_start();
    include "connection.php";
   
    $stickerColor= $_POST["iStickerColor"];
    $stickerColorTol=(int) $_POST["iStickerColorTol"];
    $refColor=$_POST["iRefColor"];
    $refColorTol= (int) $_POST["iRefColorTol"];
    $angleTol=(int) $_POST["iAngleTol"];
    $insertSetting="insert into setting (STICKER_COLOR, STICKER_COLOR_TOL, REF_COLOR, 
        REF_COLOR_TOL, ANGLE_TOL,ACCOUNT) values (
        '$stickerColor', $stickerColorTol, '$refColor', $refColorTol, $angleTol, 'ADMIN')";

    echo "SETTING[13]: " . $insertSetting;
    $conn->query($insertSetting);
    
    $_SESSION["sticker-color"]=$stickerColor;
    $_SESSION["sticker-color-tol"]=$stickerColorTol;
    $_SESSION["ref-color"]=$refColor;
    $_SESSION["ref-color-tol"]=$refColorTol;
    $_SESSION["angle-tol"]=$angleTol;
   
?>