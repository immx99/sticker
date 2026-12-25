<?php
if (empty(session_id()) || !isset($_SESSION)) {
  include "connection.php";
  session_start();
  $sql="select PRODUCT, STICKER_COLOR, STICKER_COLOR_TOL, STICKER_AREA_INV, 
          REF_COLOR, REF_COLOR_TOL, REF_AREA_INV,
          ANGLE_TOL, REF_ANGLE_COMPARE, IMAGE_PATH from SETTING
        where ACCOUNT='ADMIN' order by ID desc limit 1"; 
  // echo $sql;
  $result = $conn->query($sql);
    while($row = $result->fetch_assoc()) {
        $product=$row["PRODUCT"];

        $stickerColor=$row["STICKER_COLOR"];
        $stickerColorTol=$row["STICKER_COLOR_TOL"];
        $stickerAreaInv=$row["STICKER_AREA_INV"];
      
       
        $refColor=$row["REF_COLOR"];
        $refColorTol=$row["REF_COLOR_TOL"];
        $refAreaInv=$row["REF_AREA_INV"];
      

        $angleTol=$row["ANGLE_TOL"];
        $refAngleCompare=$row["REF_ANGLE_COMPARE"];
        $imagePath=$row["IMAGE_PATH"];
        // echo "INDEX[20]: ". $stickerAreaInv . "," . $refAreaInv;
    } 
    $_SESSION["product"]=$product;

    $_SESSION["sticker-color"]=$stickerColor;
    $_SESSION["sticker-color-tol"]=$stickerColorTol;
    $_SESSION["sticker-area-inv"]=$stickerAreaInv;
   

    $_SESSION["ref-color"]=$refColor;
    $_SESSION["ref-color-tol"]=$refColorTol;
    $_SESSION["ref-area-inv"]=$refAreaInv;
  
    $_SESSION["angle-tol"]=$angleTol;
    $_SESSION["ref-angle-compare"]=$refAngleCompare;
    $_SESSION["image-path"]=$imagePath;

} else {

    $stickerColor=$_SESSION["sticker-color"];
    $stickerColorTol=$_SESSION["sticker-color-tol"];
    $stickerAreaInv=$_SESSION["sticker-area-inv"];
  
    $refColor=$_SESSION["ref-color"];
    $refColorTol=$_SESSION["ref-color-tol"];
    $refAreaInv=$_SESSION["ref-area-inv"];
  

    $angleTol=$_SESSION["angle-tol"];
    $refAngleCompare=$_SESSION["ref-angle-compare"];
}
// echo $stickerAreaInv . "," . $refAreaInv;
$product=$_SESSION["product"];
$stickerAreaInvArr=json_decode($stickerAreaInv,true);
$refAreaInvArr=json_decode($refAreaInv, true);
$xStickerStart=$stickerAreaInvArr["xStart"];
$yStickerStart=$stickerAreaInvArr["yStart"];
$xStickerEnd=$stickerAreaInvArr["xEnd"];
$yStickerEnd=$stickerAreaInvArr["yEnd"];

$xRefStart=$refAreaInvArr["xStart"];
$yRefStart=$refAreaInvArr["yStart"];
$xRefEnd=$refAreaInvArr["xEnd"];
$yRefEnd=$refAreaInvArr["yEnd"];




?>

<!doctype html>
<html lang="en">
   <head>
      <title>Bootstrap Example</title>
      <meta charset="utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<style>
  .canvas-wrapper {
    width: 640px;
    max-width: 100%;
    height: 420px;
    overflow: auto;
    border: 1px solid #ccc;
    box-sizing: border-box;
  }
  #folderCanvas {
    display: block;
  }
  .setting-canvas-wrapper {
    width: 750px;
    max-width: 100%;
    height: 1000px;
    overflow: auto;
    border: 1px solid #ccc;
    box-sizing: border-box;
  }
</style>
   <body>
      <h2>Sticker Checker</h2>
     
      <ul class="nav nav-tabs" id="myTab" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Work</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Setting</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact-tab-pane" type="button" role="tab" aria-controls="contact-tab-pane" aria-selected="false" disabled>Contact</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="disabled-tab" data-bs-toggle="tab" data-bs-target="#disabled-tab-pane" type="button" role="tab" aria-controls="disabled-tab-pane" aria-selected="false" disabled></button>
          </li>
        </ul>

        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
              <div class="container-fluid mt-3">
                 <div class="row"> 
                    <div class="col-12" style="overflow-x:auto;">
                        <input type="file" id="folderInput" webkitdirectory directory multiple />
                        <br>
                        <div class="canvas-wrapper">
                          <canvas id="folderCanvas"></canvas>
                        </div>
                    </div> 
                    <div style="margin: 10px 0;">
                      <button type="button" id="prevBtn" disabled>Prev</button>
                      <button type="button" id="nextBtn" disabled>Next</button>
                      <span id="counter">0 / 0</span>
                    </div>

                    <p id="fileInfo" style="font-family: monospace; font-size: 13px;"></p>

                   



                    <ul class="pagination">
                        <li class="page-item disabled" id="liPrev"><a class="page-link" href="javascript:void(0)" onclick="prev()">Previous</a></li>
                        <li class="page-item disabled" id="liProcess"><a class="page-link" href="javascript:void(0)" onclick="prev()">Process</a></li>
                        <li class="page-item disabled" id="liNext"><a class="page-link" href="javascript:void(0)" onclick="next()">Next</a></li>
                    </ul>
                    <!-- <div id="info">Klik bagian mana saja pada gambar untuk melihat data pixel...</div> -->
                  </div>
                  <div class="row">
                      <div class="col-12 m-4">
                            <div class="table-responsive">
                                <table id="tblRekap" class="table table-bordered">
                                  <thead>
                                      <tr>
                                        <th>No.</th>
                                        <th>Nama Gambar</th>
                                        <th>Sudut</th>
                                        <th>Status</th>
                                      </tr>
                                  </thead>
                                  <tbody>

                                  </tbody>
                                  </table>
                          </div>
                    </div>  
              
                
                <div id="hasil"></div>
                <!-- <div id="hasilSudut"></div>-->
              </div>
</div>
            </div>


            <div class="tab-pane fade show active" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">             
               <div class="container-fluid mt-3">
                   <form  method="POST" id="settingForm">
                    <div class="row"> 
                        <input type="file" class="form-control" id="iSettingPicture" name="file_image" accept="image/*,.zip" />
                    </div>
                    <div class="col-4">
                        <button hidden type="button" class= "btn btn-primary" id="uploadBtn"/>Upload</button>
                        <p id="status"></p>
                    </div>
                    
                  <div class="row">  
                      <div class="col-12 col-lg-8">  
                        <div class="setting-canvas-wrapper">
                            <canvas id="settingCanvas"></canvas>
                        </div>
                      </div> 
                  
                    <div class="col-12 col-lg-4" >
                     
                          <div class="table-responsive">
                            <table id="tblSetting" class="table text-secondary">
                              <tr><th><h4><strong>Pengaturan</strong></h4></th>
                                  <th>
                                      <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="settingSwitch" checked>
                                        <label hidden id="lblSetting" class="form-check-label" for="switchCheckDefault">lock</label>
                                      </div>
                                  </th>
                                  
                              </tr>

                              <tr id="trProduct">
                                <td colspan="2"><label id="lblProduct" for="lblProduct" class="form-control">Produk</label></td>
    
                                <td> <input hidden id="iProduct" name="iProduct" type="text" class="form-control">
                                      <select id="selProduct" name="selProduct" class="form-select" aria-label="Default select example" style="text-align:right;">
                                        <option value="Coolant" selected>Coolant</option>
                                        <option value="Clink">Clink</option>
                                      </select></td>
                              </tr>
                              <tr><th colspan="3"><h5><strong>Stiker</strong></h5></th></tr>
                              <tr id="trStickerColor">    
                                <td ><label for="lblStickerColor" id="idLblStickerColor" class="form-control">Warna</label></td>
                                <td><input class="form-check-input ms-2" value=0 type="radio" name="settingRadio" id="settingRadio0"  disabled></td>
                                <td><input hidden id="iStickerColor" name="iStickerColor" type="text" value="<?=$stickerColor?>" class="form-control" style="text-align: right;">             
                                <div id="divStickerColor" style="text-align: right;"><?=$stickerColor?><span style="display:inline-block;width:14px;height:14px;background:<?=$stickerColor?> ;border:1px solid #000;vertical-align:middle;"></span></div></td>
                              </tr>
                              <tr>
                                <td colspan="2"><label for="lblStickerColorTol" class="form-control">Toleransi Warna</label></td>
                                <td><input disabled id="iStickerColorTol" name="iStickerColorTol" type="text" class="form-control" style="text-align: right;" value="<?=$stickerColorTol?>"></td>
                              </tr>
                              <tr id="trStickerAreaInv">         
                                <td ><label for="lblStickerAreaInv" class="form-control">Area Investigasi</label></td>
                                <td><input class="form-check-input ms-2" value=0 type="radio" name="settingRadio" id="settingRadio1"></td>
                                <td><input id="iStickerAreaInv" hidden name="iStickerAreaInv" type="text" value='<?=$stickerAreaInv?>' class="form-control" style="text-align: right;">                
                                <div id="divStickerAreaInv" style="text-align: right;">
                                  <?php echo "rect (" . $xStickerStart . "," .
                                                        $yStickerStart . "," . 
                                                        $xStickerEnd . "," .
                                                        $yStickerEnd . ")";
                                  ?> 
                                </div></td>
                              </tr>
                              
                              <tr><th colspan="3"><h5><strong>Acuan</strong></h5><th></tr>
                            
                              <tr id="trRefColor">     
                                <td><label for="lblRefColor" class="form-control">Warna Acuan</label></td>
                                <td><input class="form-check-input ms-2" value=0 type="radio" name="settingRadio" id="settingRadio2"></td>
                                <td><input hidden id="iRefColor" name="iRefColor" type="text" value="<?=$refColor?>" class="form-control" style="text-align: right;">                
                                  <div id="divRefColor" style="text-align: right;"><?=$refColor?><span style="display:inline-block;width:14px;height:14px;background:<?=$refColor?>;border:1px solid #000;vertical-align:middle;"></span></div></td>
                              </tr>
                              <tr>              
                                <td colspan="2"><label for="lRefColorTol" class="form-control">Toleransi Warna</label></td>
                                <td><input disabled id="iRefColorTol" name="iRefColorTol" class="form-control" style="text-align: right;" value=<?=$refColorTol?>></td>
                              </tr>
                              <tr id="trRefAreaInv">
                                <td ><label for="lblRefAreaInv" class="form-control">Area Investigasi</label></td>
                                <td><input class="form-check-input ms-2" value=0 type="radio" name="settingRadio" id="settingRadio3"></td>
                                <td><input id="iRefAreaInv" hidden name="iRefAreaInv" type="text" value='<?=$refAreaInv?>' class="form-control" style="text-align: right;">                
                                <div id="divRefAreaInv" style="text-align: right;">
                                    <?php echo "rect (" . $xRefStart . "," .
                                                        $yRefStart . "," . 
                                                        $xRefEnd . "," .
                                                        $yRefEnd . ")";
                                  ?> 
                                  
                                  </div></td>
                              </tr>
                              <tr>
                                <td colspan="2"><label hidden for="lblRefAreaPos" class="form-control">Posisi Area Investigasi</label></td>
                                <td><select hidden id="selRefAreaPos" name="selRefAreaPos" class="form-select" aria-label="Default select example" style="text-align:right;">
                                        <option id="oRefAreaPosAtas" value="Atas" selected>Atas</option>
                                        <option id="oRefAreaPosBawah" value="Bawah">Bawah</option>
                                        <option id="oRefAreaPosKiri" value="Kiri">Kiri</option>
                                        <option id="oRefAreaPosKanan" value="Kanan">Kanan</option>
                                      </select>
                                    
                                </td>
                              </tr>
                                <tr><th colspan="3"><h5><strong>----------------------------------------</strong></h5></th></tr>
                              <tr>
                                <td colspan="2"><label class="form-control" >Toleransi perbedaan Sudut (&deg;)</label></td>
                                <td ><input disabled id="iAngleTol" name="iAngleTol" class="form-control" style="text-align: right;" value=<?=$angleTol?>></td>
                              </tr>
                            <tr id="trRefAngleCompare">     
                                <td><label class="form-control" >Perbandingan Sudut(&deg;)</label></td>
                                <td><input disabled class="form-check-input ms-2" value=0 type="radio" name="settingRadio" id="settingRadio4"></td>
                                <td > <select hidden id="selRefAngleCompare" name="selRefAngleCompare" class="form-select" aria-label="Default select example" style="text-align:right;">
                                        <option id="oSelRefAngleCompare0" value=0 selected>0&deg;</option>
                                        <option id="oSelRefAngleCompare60" value=60>60&deg;</option>
                                        <option id="oSelRefAngleCompare90" value=90>90&deg;</option>
                                        <option id="oSelRefAngleCompare120" value=120>120&deg;</option>
                                      </select>
                                      <input disabled id="iRefAngleCompare" name="iRefAngleCompare" type="text" class="form-control" value=<?=$refAngleCompare?> style="text-align:right;">
                                </td>
                                 <input hidden name="iImagePath" value="<?=$imagePath?>"/>
                              </tr>
                            </table>
                          </div>
                          <button id="saveBtn" type="button" class="btn btn-primary" disabled>Save</button>
                        </form>
                    </div>                 
                </div> 
              
                <div class="row">
                  <div class="col-12 col-lg-4" style="overflow-x:auto;">
                            <div class="footer" style="text-align: center;">
                              <label id="lblGambar" ></label>
                            </div>
                    </div>  
                </div> 
                 <div id="hasilSetting"></div>
            </div>
      </div>   
</div>
</body>
</html>



<script>
const folderInput = document.getElementById("folderInput");
const prevBtn = document.getElementById("prevBtn");
const nextBtn = document.getElementById("nextBtn");
const counterEl = document.getElementById("counter");
const fileInfoEl = document.getElementById("fileInfo");
const canvas = document.getElementById("folderCanvas");
const ctx = canvas.getContext("2d");

let images = [];
let currentIndex = 0;
let activeObjectUrl = null;

function isImageFile(file) {
  return (
    file.type.startsWith("image/") ||
    /\.(png|jpe?g|webp|gif|bmp)$/i.test(file.name)
  );
}

function updateControls() {
  const total = images.length;
  counterEl.textContent = total ? `${currentIndex + 1} / ${total}` : "0 / 0";
  prevBtn.disabled = total === 0 || currentIndex <= 0;
  nextBtn.disabled = total === 0 || currentIndex >= total - 1;
}

function renderAt(index) {
  if (!images.length) {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    fileInfoEl.textContent = "Tidak ada file gambar di folder tersebut.";
    updateControls();
    return;
  }

  currentIndex = Math.max(0, Math.min(index, images.length - 1));
  const file = images[currentIndex];

  if (activeObjectUrl) {
    URL.revokeObjectURL(activeObjectUrl);
    activeObjectUrl = null;
  }

  const url = URL.createObjectURL(file);
  activeObjectUrl = url;

  const img = new Image();
  img.onload = function () {
    // Jika URL sudah diganti karena user klik Next cepat, abaikan render lama
    if (url !== activeObjectUrl) return;

    // Mode 1: ukuran asli (tanpa skala) -> pakai canvas-wrapper overflow: auto
    canvas.width = img.naturalWidth;
    canvas.height = img.naturalHeight;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.drawImage(img, 0, 0);

    fileInfoEl.textContent = file.webkitRelativePath || file.name;
    updateControls();
  };

  img.onerror = function () {
    if (url !== activeObjectUrl) return;
    fileInfoEl.textContent = `Gagal memuat: ${file.webkitRelativePath || file.name}`;
    updateControls();
  };

  img.src = url;
}

folderInput.addEventListener("change", function () {
  const allFiles = Array.from(this.files || []);
  images = allFiles
    .filter(isImageFile)
    .sort((a, b) =>
      (a.webkitRelativePath || a.name).localeCompare(b.webkitRelativePath || b.name)
    );

  currentIndex = 0;
  renderAt(0);
});

prevBtn.addEventListener("click", () => renderAt(currentIndex - 1));
nextBtn.addEventListener("click", () => renderAt(currentIndex + 1));


folderInput.addEventListener("change", function () {
  const allFiles = Array.from(this.files || []);
  console.log("Total file terbaca:", allFiles.length);

  images = allFiles
    .filter((file) =>
      file.type.startsWith("image/") ||
      /\.(png|jpe?g|webp|gif|bmp)$/i.test(file.name)
    )
    .sort((a, b) =>
      (a.webkitRelativePath || a.name).localeCompare(b.webkitRelativePath || b.name)
    );

  console.log("Total gambar terfilter:", images.length, images.map(f => f.name));

  currentIndex = 0;
  updateControls(); // panggil langsung agar Next/Prev hidup meski gambar masih loading
  renderAt(0);
});


// ==========================================SETTING====================================

$(function () {
  $(document).on("change", "#settingSwitch", function () {
    const isChecked = $(this).is(":checked");
    // $("#lblSetting").text(isChecked ? "locked" : "unlocked");
    $("#settingRadio0").prop("disabled", isChecked);
    $("#settingRadio0").prop("checked", !isChecked);
    $("#settingRadio1").prop("disabled", isChecked);
    $("#settingRadio1").prop("checked", !isChecked);
    $("#settingRadio2").prop("disabled", isChecked);
    $("#settingRadio2").prop("checked", !isChecked);
    $("#settingRadio3").prop("disabled", isChecked);
    $("#settingRadio2").prop("checked", !isChecked);   
    $("#settingRadio4").prop("disabled", isChecked);
    $("#settingRadio4").prop("checked", !isChecked);

    $("#iStickerColorTol").removeAttr("disabled", !isChecked)
    $("#iStickerColorTol").prop("disabled", isChecked)
   
    $("#iRefColorTol").removeAttr("disabled", !isChecked)
    $("#iRefColorTol").prop("disabled", isChecked)
   
    $("#iAngleTol").removeAttr("disabled", !isChecked)
    $("#iAngleTol").prop("disabled", isChecked)
      
    $("#iRefAngleCompare").removeAttr("disabled", !isChecked)
    $("#iRefAngleCompare").prop("disabled", isChecked)
   

    // $("#saveBtn").prop("disabled", isChecked); //sama dengan removeAttr
    // $("#saveBtn").prop("disabled", !isChecked);

    $("#tblSetting")
      .toggleClass("text-secondary", isChecked)
      .toggleClass("text-dark", !isChecked);
  });
});


$("#selProduct").on("change", function() {
  console.log("Nilai baru warna sticker: ", $(this).val());
  $("#saveBtn").prop("disabled", false); //sama dengan removeAttr
});

$("#iStickerColor").on("change", function() {
  console.log("Nilai baru warna sticker: ", $(this).val());
  $("#saveBtn").prop("disabled", false); //sama dengan removeAttr
});
$("#iStickerColorTol").on("change", function() {
  console.log("Nilai baru toleransi warna: ", $(this).val());
   $("#saveBtn").prop("disabled", false);
});
$("#iStickerAreaInv").on("change", function() {
  //  alert("TD CHECKED");
    $("#saveBtn").prop("disabled", false); //sama dengan removeAttr
});
$("#selStickerAreaPos").on("change", function() {
  //  alert("TD CHECKED");
    $("#saveBtn").prop("disabled", false); //sama dengan removeAttr
});

$("#iRefColor").on("change", function() {
  console.log("Nilai baru warna acuan: ", $(this).val());
   $("#saveBtn").prop("disabled", false);
});

$("#iRefAreaInv").on("change", function() {
  // console.log("Nilai baru warna acuan: ", $(this).val());
   $("#saveBtn").prop("disabled", false);
});
$("#selRefAreaPos").on("change", function() {
  // console.log("Nilai baru warna acuan: ", $(this).val());
   $("#saveBtn").prop("disabled", false);
});


$("#iRefAngleCompare").on("change", function() {
  // console.log("Nilai baru warna acuan: ", $(this).val());
   $("#saveBtn").prop("disabled", false);
});


$("#iRefColorTol").on("change", function() {
  console.log("Nilai baru warna acuan: ", $(this).val());
   $("#saveBtn").prop("disabled", false);
});

$("#iAngleTol").on("change", function() {
  // console.log("Nilai baru warna acuan: ", $(this).val());
   $("#saveBtn").prop("disabled", false);
});

$("#selRefAngleCompare").on("change", function() {
  // console.log("Nilai baru warna acuan: ", $(this).val());
   $("#saveBtn").prop("disabled", false);
});

$("#iProduct").on("change", function() {
  // console.log("Nilai baru warna acuan: ", $(this).val());
   $("#saveBtn").prop("disabled", false);
});



$("#trStickerColor").on("click", function() {
  //  alert("TD CHECKED");
  if (!$('#settingSwitch').is(':checked')) {
      $('#settingRadio0').prop('checked', true);
  }
});


$("#trStickerAreaInv").on("click", function() {
  //  alert("TD CHECKED");
  if (!$('#settingSwitch').is(':checked')) {
      $('#settingRadio1').prop('checked', true);
      drawMode="dash";
  }
});
$("#trRefColor").on("click", function() {
  //  alert("TD CHECKED");
   $('#settingRadio2').prop('checked', true);
});
$("#trRefAreaInv").on("click", function() {
  //  alert("TD CHECKED");
  if (!$('#settingSwitch').is(':checked')) {
      $('#settingRadio3').prop('checked', true);
      drawMode="dash";
  }
});
$("#trRefAngleCompare").on("click", function() {
  //  alert("TD CHECKED");
   if (!$('#settingSwitch').is(':checked')) {
      $('#settingRadio4').prop('checked', true);
      drawMode="solid";
   }
   
});




  const inputEl = document.getElementById("iSettingPicture");
  const settingCanvas = document.getElementById("settingCanvas");
  const settingCtx = settingCanvas.getContext("2d");

  inputEl.addEventListener("change", function () {
    const file = this.files?.[0];
    if (!file || !file.type.startsWith("image/")) return;

    const settingUrl = URL.createObjectURL(file);
    const settingImg = new Image();

    settingImg.onload = function () {
      // 1. Ukuran canvas = ukuran asli gambar (tanpa skala)
      settingCanvas.width = settingImg.naturalWidth;
      settingCanvas.height = settingImg.naturalHeight;

      // 2. Gambar 1:1 tanpa parameter scale
      settingCtx.clearRect(0, 0, settingCanvas.width, settingCanvas.height);
      settingCtx.drawImage(settingImg, 0, 0);

      URL.revokeObjectURL(settingUrl);
    };

    settingImg.src = settingUrl;
  });

  let isDrawing = false;
let xStart = 0, yStart = 0;
let xEnd = 0, yEnd = 0;

let savedImageData = null;
let dashOffset = 0;
let animationId = null;

function drawSelection() {
  if (!savedImageData) return;

  settingCtx.putImageData(savedImageData, 0, 0);

  const x = Math.min(xStart, xEnd);
  const y = Math.min(yStart, yEnd);
  const w = Math.abs(xEnd - xStart);
  const h = Math.abs(yEnd - yStart);

  if (w === 0 || h === 0) return;

  settingCtx.save();
  settingCtx.fillStyle = 'rgba(0, 123, 255, 0.08)';
  settingCtx.fillRect(x, y, w, h);

  settingCtx.lineWidth = 1;

  switch (drawMode) {
      case "dash":
          // Lapisan putih solid
          settingCtx.setLineDash([]);
          settingCtx.strokeStyle = '#ffffff';
          settingCtx.strokeRect(x, y, w, h);

          // Lapisan hitam putus-putus berjalan
          settingCtx.setLineDash([6, 4]);
          settingCtx.lineDashOffset = -dashOffset;
          settingCtx.strokeStyle = '#000000';
          settingCtx.strokeRect(x, y, w, h);
          settingCtx.restore();
          break;
      case "solid":
           // Lapisan putih solid
          // settingCtxsetLineDash([]);
          // settingCtxstrokeStyle = '#ffffff';
          // settingCtxstrokeRect(x, y, w, h);

          settingCtx.strokeStyle ='#ffffff';
          settingCtx.lineWidth = 1;
          settingCtx.beginPath();
          settingCtx.moveTo(xStart, yStart);
          settingCtx.lineTo(xEnd, yEnd);
          settingCtx.stroke();
         
          break;
  }
}

function animate() {
  dashOffset = (dashOffset + 0.5) % 10;
  drawSelection();
  animationId = requestAnimationFrame(animate);
}

function getCanvasPos(e) {
  const rect = canvas.getBoundingClientRect();
  return {
    x: e.clientX - rect.left,
    y: e.clientY - rect.top
  };
}

function getsettingCanvasPos(e) {
  const rect = settingCanvas.getBoundingClientRect();
  return {
    x: e.clientX - rect.left,
    y: e.clientY - rect.top
  };
}



 
    settingCanvas.addEventListener("click", (e) => {
            // 1. Mendapatkan koordinat X dan Y yang presisi
            const rect = settingCanvas.getBoundingClientRect();
            const x = Math.floor(e.clientX - rect.left);
            const y = Math.floor(e.clientY - rect.top);

            // 2. Mendapatkan data warna RGBA pada pixel tersebut
            const pixel = settingCtx.getImageData(x, y, 1, 1).data;
            const r = pixel[0];
            const g = pixel[1];
            const b = pixel[2];
            const a = (pixel[3] / 255).toFixed(2);

            // Konversi RGB ke HEX
            const hex =
               "#" +
               [r, g, b]
                  .map((v) => v.toString(16).padStart(2, "0"))
                  .join("")
                  .toUpperCase();

        // info.innerHTML = `
        // <strong>Koordinat:</strong> X = ${x}, Y = ${y} <br>
        // <strong>RGB:</strong> rgb(${r}, ${g}, ${b}) | <strong>Alpha:</strong> ${a} <br>
        // <strong>HEX:</strong> ${hex} <span style="display:inline-block;width:14px;height:14px;background:${hex};border:1px solid #000;vertical-align:middle;"></span>`;
       
        if ($('#settingRadio0').is(':checked') && !$('#settingSwitch').is(':checked')) {
            $("#iStickerColor").val(`${hex}`).trigger("change");
            $('#divStickerColor').html(`${hex}<span style="display:inline-block;width:14px;height:14px;background:${hex};border:1px solid #000;vertical-align:middle;"></span>`);
        } 
        if ($('#settingRadio2').is(':checked') && !$('#settingSwitch').is(':checked')) {
            $("#iRefColor").val(`${hex}`).trigger("change");
            $('#divRefColor').html(`${hex}<span style="display:inline-block;width:14px;height:14px;background:${hex};border:1px solid #000;vertical-align:middle;"></span>`);
        }
       
       
      });



settingCanvas.addEventListener('mousedown', (e) => {
  if (animationId) {
    // if (drawMode=="dash") {
        cancelAnimationFrame(animationId);
        animationId = null;
      // } 
  }
  // alert ("Mouse down");
  if (savedImageData) {
    settingCtx.putImageData(savedImageData, 0, 0);
  } else {
    savedImageData = settingCtx.getImageData(0, 0, settingCanvas.width, settingCanvas.height);
  }

  const pos = getsettingCanvasPos(e);
  xStart = xEnd = pos.x;
  yStart = yEnd = pos.y;
  isDrawing = true;

  animationId = requestAnimationFrame(animate);

});

settingCanvas.addEventListener('mousemove', (e) => {
  if (!isDrawing) return;
  const pos = getsettingCanvasPos(e);
  xEnd = pos.x;
  yEnd = pos.y;
});

settingCanvas.addEventListener('mouseup', (e) => {
  if (!isDrawing) return;
  isDrawing = false;

  const pos = getsettingCanvasPos(e);
  xEnd = pos.x;
  yEnd = pos.y;

  // Jika hanya diklik tanpa drag, hentikan animasi & kembalikan canvas
  if (xStart === xEnd || yStart === yEnd) {
    cancelAnimationFrame(animationId);
    animationId = null;
    settingCtx.putImageData(savedImageData, 0, 0);
    return;
  }

  console.log('Titik:', { xStart, yStart, xEnd, yEnd });
 
      if ($('#settingRadio1').is(':checked') && !$('#settingSwitch').is(':checked')) {
          $("#iStickerAreaInv").val(`{"xStart":${Math.round(xStart)},"yStart":${Math.round(yStart)},"xEnd":${Math.round(xEnd)},"yEnd":${Math.round(yEnd)}}`).trigger("change");
          $('#divStickerAreaInv').html(`rect(${Math.round(xStart)},${Math.round(yStart)},${Math.round(xEnd)},${Math.round(yEnd)})`);
          drawMode="dash";
      } 
      if ($('#settingRadio3').is(':checked') && !$('#settingSwitch').is(':checked')) {
          $("#iRefAreaInv").val(`{"xStart":${Math.round(xStart)},"yStart":${Math.round(yStart)},"xEnd":${Math.round(xEnd)},"yEnd":${Math.round(yEnd)}}`).trigger("change");
          $('#divRefAreaInv').html(`rect(${Math.round(xStart)},${Math.round(yStart)},${Math.round(xEnd)},${Math.round(yEnd)})`);      
          drawMode="dash";       
      }
      if ($('#settingRadio4').is(':checked') && !$('#settingSwitch').is(':checked')) {
          recordSolidLineAndUpdateInput(xStart, yStart, xEnd, yEnd);
          drawMode="solid";  
      }       
});

let solidLines = []; // Menyimpan 2 garis solid terakhir: [{x1, y1, x2, y2}, ...]

function getAngleBetweenTwoLinesDeg(lineA, lineB) {
  const angleA = Math.atan2(lineA.y2 - lineA.y1, lineA.x2 - lineA.x1);
  const angleB = Math.atan2(lineB.y2 - lineB.y1, lineB.x2 - lineB.x1);

  let diffDeg = Math.abs(((angleB - angleA) * 180) / Math.PI) % 360;
  if (diffDeg > 180) {
    diffDeg = 360 - diffDeg;
  }
  return 180 - diffDeg;
}

function recordSolidLineAndUpdateInput(x1, y1, x2, y2) {
  // Abaikan klik tanpa drag
  if (x1 === x2 && y1 === y2) return;

  solidLines.push({ x1, y1, x2, y2 });

  // Simpan hanya 2 garis solid terakhir
  if (solidLines.length > 2) {
    solidLines.shift();
  }

  // Hitung sudut begitu minimal ada 2 garis solid
  if (solidLines.length === 2) {
    if (workMode="setting") {
        const settingAngle = getAngleBetweenTwoLinesDeg(solidLines[0], solidLines[1]);
        $('#iRefAngleCompare').val(settingAngle.toFixed(2)).trigger('change');
        solidLines = [];
    }
     if (workMode="work") {
        const workAngle = getAngleBetweenTwoLinesDeg(solidLines[0], solidLines[1]);
        solidLines = [];
        return workAngle;
    }
    

  }
}


$("#trProduct").on("dblclick", function() {
    const isChecked = $("#settingSwitch").prop("checked");

    if (isChecked) {
       
        // Kondisi 2: Switch mati (unchecked)
        // Contoh: paksa #selProduct selalu muncul dan #iProduct sembunyi
        $("#selProduct").prop("hidden", false);
        $("#iProduct").prop("hidden", true);
    } else {
         // Kondisi 1: Switch aktif (checked), fitur toggle berjalan normal
        const isSelHidden = $("#selProduct").prop("hidden");
        $("#selProduct").prop("hidden", !isSelHidden);
        $("#iProduct").prop("hidden", isSelHidden);
    }


});



$('#saveBtn').on('click', function() {  
   const isSelHidden = $("#selProduct").prop("hidden");
    if (isSelHidden && $("#iProduct").val()!=null) {
        const file = $("#iSettingPicture")[0]?.files?.[0];
        if (!file) {
          alert("Pilih file terlebih dahulu.");
          return;
        }

        const formEl = document.getElementById("settingForm"); // atau $("#settingForm")[0]
        const formData = new FormData(formEl); // otomatis membawa semua input teks + <input type="file">

        $.ajax({
          url: "setting_upload.php",
          type: "POST",
          data: formData,
          processData: false, // wajib untuk FormData
          contentType: false, // wajib agar multipart/form-data terkirim benar
          cache: false,
          success: function (data) {
            console.log(data);
            alert("INDEX[871]: Setting was saved successfully");
            $("#settingSwitch").prop("checked", true);
          }
        })
        .fail(function (jqXHR, textStatus, errorThrown) {
          var errDetail =
            "ERROR: INDEX[873] Can not add data | status=" +
            jqXHR.status +
            " (" +
            textStatus +
            ") | " +
            errorThrown;
          console.error(errDetail, jqXHR.responseText);
        });
    } else {

        console.log("SETTING SAVED");
        // myFile="setting.txt";
        $.ajax({
            url: "setting.php",  
            type: "POST",
            data: $('#settingForm').serialize(),
            cache: false,
            success: function(data) {
                    console.log(data);                
                    alert("INDEX[896]: Setting was saved successfully");
                    $("#settingSwitch").prop('checked',true);
            }
        })
        
        .fail(function(jqXHR, textStatus, errorThrown) {
            var f = "error.log";
            var errDetail = "ERROR: ADC[2736] Can not add data | status=" + jqXHR.status + " (" + textStatus + ") | " + errorThrown;
            writeTextFile(f, errDetail);
            console.error(errDetail, jqXHR.responseText);    
        });
      }  
    

    $("#saveBtn").prop("disabled", true);
    $("#selProduct").removeAttr("hidden");
    $("#iProduct").prop("hidden", true);


});



</script>


</script>
