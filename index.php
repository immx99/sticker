<?php
if (empty(session_id()) || !isset($_SESSION)) {
  include "connection.php";
  session_start();
  $sql="select PRODUCT, STICKER_COLOR, STICKER_COLOR_TOL, STICKER_AREA_INV,  REF_COLOR, REF_COLOR_TOL,
          REF_AREA_INV, ANGLE_TOL, REF_ANGLE_COMPARE from SETTING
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

  $xRefStart=$refAreaInvArr["xStart"];;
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
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
   </head>
    <style>
         canvas {
            border: 1px solid #333;
            cursor: crosshair;
         }
         #info {
            font-family: monospace;
            margin-top: 10px;
            font-size: 16px;
         }
      </style>
   <body>
      <div class="container-fluid mt-3">
         <div class="row">
            <div class="col-12" style="overflow-x:auto;">
                <h2>Sticker Checker</h2>
            </div>
            <div class="col-12" style="overflow-x:auto;">
                  <input type="file" id="folderInput" webkitdirectory directory multiple />
             </div> 
         </div>
        <div class="row">
            <div class="col-12 col-lg-8" style="overflow-x:auto;">
                  <canvas id="kanvas"></canvas> 
            </div>      
             <div class="col-12 col-lg-4">
                  <!-- <br class="d-lg-block"><br  class="d-lg-block"><br  class="d-lg-block"><br  class="d-lg-block"> -->
                  <form  method="POST" id="setting_form">
                  <div class="table">
                    <table>
                      <tr><th colspan="3"><h4><strong>Pengaturan</strong></h4><th><tr>
                      <tr>
                        <td colspan="2"><label for="lblProduct" class="form-control">Produk</label></td>
                        <td><select id="selProduct" name="selProduct" class="form-select" aria-label="Default select example" style="text-align:right;">
                                <option value="Coolant" selected>Coolant</option>
                                <option value="Clink">Clink</option>
                              </select></td>
                      </tr>
                      <tr id="trStickerColor">    
                        <td ><label for="lblStickerColor" id="idLblStickerColor" class="form-control">Warna Stiker</label></td>
                        <td "><input class="form-check-input ms-2" value=0 type="radio" name="radioColor" id="radioColor0" checked></td>
                        <td><input id="iStickerColor" hidden name="iStickerColor" type="text" value="<?=$stickerColor?>" class="form-control" style="text-align: right;">             
                        <div id="divStickerColor" style="text-align: right;"><?=$stickerColor?><span style="display:inline-block;width:14px;height:14px;background:<?=$stickerColor?> ;border:1px solid #000;vertical-align:middle;"></span></div></td>
                      </tr>
                      <tr>
                        <td colspan="2"><label for="lblStickerColorTol" class="form-control">Toleransi Warna Stiker</label></td>
                        <td><input id="iStickerColorTol" name="iStickerColorTol" type="text" class="form-control" style="text-align: right;" value="<?=$stickerColorTol?>"></td>
                      </tr>
                      <tr id="trStickerAreaInv">         
                        <td ><label for="lblStickerAreaInv" class="form-control">Area Investigasi Sticker</label></td>
                        <td><input class="form-check-input ms-2" value=0 type="radio" name="radioColor" id="radioColor1"></td>
                        <td><input id="iStickerAreaInv" hidden name="iStickerAreaInv" type="text" value='<?=$stickerAreaInv?>' class="form-control" style="text-align: right;">                
                        <div id="divStickerAreaInv" style="text-align: right;">
                          <?php echo "rect (" . $xStickerStart . "," .
                                                $yStickerStart . "," . 
                                                $xStickerEnd . "," .
                                                $yStickerEnd . ")";
                          ?> 
                        </div></td>
                      </tr>
                      <tr>
                        <td colspan="2"><label for="lRefColorTol" class="form-control">Toleransi Warna Acuan</label></td>
                        <td><input id="iRefColorTol" name="iRefColorTol" class="form-control" style="text-align: right;" value=<?=$refColorTol?>></td>
                      </tr>
                      <tr id="trRefColor">     
                        <td><label for="lblRefColor" class="form-control">Warna Acuan</label></td>
                        <td><input class="form-check-input ms-2" value=0 type="radio" name="radioColor" id="radioColor2"></td>
                        <td><input id="iRefColor" hidden name="iRefColor" type="text" value="<?=$refColor?>" class="form-control" style="text-align: right;">                
                          <div id="divRefColor" style="text-align: right;"><?=$refColor?><span style="display:inline-block;width:14px;height:14px;background:<?=$refColor?>;border:1px solid #000;vertical-align:middle;"></span></div></td>
                      </tr>
                       <tr id="trRefAreaInv">
                        <td ><label for="lblRefAreaInv" class="form-control">Area Investigasi Acuan</label></td>
                        <td><input class="form-check-input ms-2" value=0 type="radio" name="radioColor" id="radioColor3"></td>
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
                        <td colspan="2"><label class="form-control" >Toleransi perbedaan Sudut (&deg;)</label></td>
                        <td ><input id="iAngleTol" name="iAngleTol" class="form-control" style="text-align: right;" value=<?=$angleTol?>></td>
                      </tr>
                      <tr>
                        <td colspan="2"><label class="form-control" >Perbandingan Sudut Acuan</label></td>
                        <td > <select id="selRefAngleCompare" name="selRefAngleCompare" class="form-select" aria-label="Default select example" style="text-align:right;">
                                <option value=0 selected>0&deg;</option>
                                <option value=60>60&deg;</option>
                                <option value=90>90&deg;</option>
                                <option value=120>120&deg;</option>
                              </select>
                        </td>
                      </tr>
                    </table>
                  </div>
                  <button id="saveBtn" type="button" class="btn btn-primary" disabled>Save</button>
                  </form>
            </div>
            <div class="col-12 col-lg-8" style="overflow-x:auto;">
                <div class="footer" style="text-align: center;">
                  <label id="lblGambar" ></label>
                </div>
            </div>
       </div>
        <ul class="pagination">
            <li class="page-item disabled" id="liPrev"><a class="page-link" href="javascript:void(0)" onclick="prev()">Previous</a></li>
            <li class="page-item disabled" id="liProcess"><a class="page-link" href="javascript:void(0)" onclick="prev()">Process</a></li>
            <li class="page-item disabled" id="liNext"><a class="page-link" href="javascript:void(0)" onclick="next()">Next</a></li>
        </ul>
        <!-- <div id="info">Klik bagian mana saja pada gambar untuk melihat data pixel...</div> -->
      </div>
       <div class="row">

      <div class="col-12">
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
    </div>  
     
     <div id="hasil"></div>
     <!-- <div id="hasilSudut"></div>     -->
           
   </body>
   <script>
    // const hx="#F6EDE8";
    
    var i=0;
    var filenames=[];

    document.getElementById("folderInput").addEventListener("change", (event) => {
      const files = event.target.files;
      for (const file of files) {
        filenames.push(file.name);
        console.log(file.name); // Menampilkan nama file
      }
      $("#liNext").removeClass("disabled");
          
    });  

    const canvas = document.getElementById("kanvas");
    const ctx = canvas.getContext("2d", { willReadFrequently: true });
    const hasil = document.getElementById("hasil");
  

    
 
    document.querySelector('#kanvas').onclick = e => console.log(`X: ${e.offsetX}, Y: ${e.offsetY}`);
   
    canvas.addEventListener("click", (e) => {
            // 1. Mendapatkan koordinat X dan Y yang presisi
            const rect = canvas.getBoundingClientRect();
            const x = Math.floor(e.clientX - rect.left);
            const y = Math.floor(e.clientY - rect.top);

            // 2. Mendapatkan data warna RGBA pada pixel tersebut
            const pixel = ctx.getImageData(x, y, 1, 1).data;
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
        if ($('#radioColor0').is(':checked')) {
            $("#iStickerColor").val(`${hex}`).trigger("change");
            $('#divStickerColor').html(`${hex}<span style="display:inline-block;width:14px;height:14px;background:${hex};border:1px solid #000;vertical-align:middle;"></span>`);
        
        } 
        if ($('#radioColor2').is(':checked')) {
            $("#iRefColor").val(`${hex}`).trigger("change");
            $('#divRefColor').html(`${hex}<span style="display:inline-block;width:14px;height:14px;background:${hex};border:1px solid #000;vertical-align:middle;"></span>`);
        }
       
      });
        
       
   
    function prev() {
        // alert (filenames[i]);
       
        if (i==0) {
           $("#liPrev").addClass("disabled");         
        } else {
            $("#liNext").removeClass("disabled");
        }
       
        $("#liNext").removeClass("disabled");
        $("#lblGambar").html(filenames[i]);
        i--;
      };

  async function next() {


  // Cegah indeks melebihi batas array filenames
  if (i >= filenames.length) {
    i = filenames.length;
    $("#liNext").addClass("disabled");
    return;
  }

  try {
    await prosesDanTampilkan();
  } catch (err) {
    console.error("Terjadi kesalahan saat memproses gambar:", err);
  }

  // Atur status tombol prev / next
  if (i <= 0) {
    $("#liPrev").addClass("disabled");
  } else {
    $("#liPrev").removeClass("disabled");
  }

  if (i >= filenames.length - 1 || i === 5) {
    $("#liNext").addClass("disabled");
  } else {
    $("#liNext").removeClass("disabled");
  }
  i++;
}

async function prosesDanTampilkan() {
  // Tunggu hingga pemrosesan gambar & perhitungan sudut selesai
  const [nilaiAngleTol, statusSudut] = await sudut();

  const sudutBulat = Number(nilaiAngleTol || 0).toFixed(2);
  const namaFile = filenames[i];

  // 1. Tampilkan hasil ke elemen HTML
  $("#hasilSudut").text(`Sudut: ${sudutBulat}° — Status: ${statusSudut}`);

  // 2. Tambahkan baris baru ke tabel menggunakan jQuery (tag <td></td> yang benar)
  const $tr = $("<tr></tr>");
  $tr.append($("<td></td>").text(`${i+1}`));
  $tr.append($("<td></td>").text(`${namaFile}`));
  $tr.append($("<td></td>").text(`${sudutBulat}°`));
  $tr.append($("<td></td>").text(`${statusSudut}`));
  $("#tblRekap tbody").append($tr);
}    
 
  function hexToRgb(hex) {
        const bersih = hex.replace("#", "");
        return {
            r: parseInt(bersih.substring(0, 2), 16),
            g: parseInt(bersih.substring(2, 4), 16),
            b: parseInt(bersih.substring(4, 6), 16),
        };
      }




function sudut() {
  return new Promise((resolve, reject) => {
    const img = new Image();
    img.src = "RC/" + filenames[i];

    img.onload = () => {
      canvas.width = img.width;
      canvas.height = img.height;
      ctx.drawImage(img, 0, 0);

      $("#lblGambar").html(filenames[i]);
      // hasil.textContent = `Gambar siap (${img.width} x ${img.height} px). Memproses warna...`;

      const rawStickerColor = $("#iStickerColor").val();
      const matchHexStickerColor = rawStickerColor.match(/#[0-9a-fA-F]{6}/);
      const rawRefColor = $("#iRefColor").val();
      const matchHexRefColor = rawRefColor.match(/#[0-9a-fA-F]{6}/);
     
      if (!matchHexStickerColor) {
        hasil.textContent = "Format warna sticker hex tidak valid.";
        resolve([0, "invalid"]);
        return;
      }

      if (!matchHexRefColor) {
        hasil.textContent = "Format warna acuan hex tidak valid.";
        resolve([0, "invalid"]);
        return;
      }

      const stickerColorTarget = hexToRgb(matchHexStickerColor[0]);
      const stickerColorTol = parseInt($("#iStickerColorTol").val());

      const refColorTarget = hexToRgb(matchHexRefColor[0]);
      const refColorTol = parseInt($("#iRefColorTol").val());

      const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
      const data = imgData.data;

      const titikDitemukan = [];
      let xkiriprev = canvas.width;
      let ykiriprev = canvas.height;
      let xkananprev = canvas.width;
      let ykananprev =canvas.height;
      let xdiffprev=0;
      let ydiffprev=300;
      let xdiff=0;
      let sudut=90;
      let sudutPrev=90;

      for (let y = 0; y < canvas.height; y++) {
        for (let x = 0; x < canvas.width; x++) {
          const idx = (y * canvas.width + x) * 4;
          const r = data[idx];
          const g = data[idx + 1];
          const b = data[idx + 2];
          const a = data[idx + 3];

          if (a === 0) continue;

          if (
            Math.abs(r - stickerColorTarget.r) <= stickerColorTol &&
            Math.abs(g - stickerColorTarget.g) <= stickerColorTol &&
            Math.abs(b - stickerColorTarget.b) <= stickerColorTol
          ) {
            titikDitemukan.push({ x, y });

            // Titik dengan nilai x terkecil = paling kiri
            if (x < xkiriprev) {
              xkiriprev = x;
              ykiriprev = y;
            } else {
              //kiri ke kanan menanjak
               if (y<ykananprev) {
                  xkananprev=x;
                  ykananprev=y;
                  break;

               } 
             
            }

            // Titik dengan nilai x terbesar = paling kanan
          
          }
        }
      }

      console.log("Xkiri,Ykiri = " + xkiriprev + ", " + ykiriprev);
      console.log("Xkanan,Ykanan = " + xkananprev + ", " + ykananprev);
      console.log(canvas.width + "," + canvas.height);
      hasil.textContent =
        `Ditemukan ${titikDitemukan.length} pixel cocok. Contoh koordinat pertama: ` +
        titikDitemukan
          .slice(0, 50)
          .map((p) => `(${p.x}, ${p.y})`)
          .join(", ");

      if (titikDitemukan.length === 0 || xkananprev < 0) {
        resolve([0, "not_found"]);
        return;
      }

    

    // 4. Gambar penanda titik & garis penghubung
    ctx.strokeStyle = "#00FF00";
    ctx.lineWidth = 1;
    for (let idxTitik = 0; idxTitik < titikDitemukan.length; idxTitik += 5) {
      const p = titikDitemukan[idxTitik];
      ctx.beginPath();
      ctx.arc(p.x, p.y, 4, 0, Math.PI * 2);
      ctx.stroke();
    }


      ctx.strokeStyle = "#FF0000";
      ctx.lineWidth = 5;
      ctx.beginPath();
      ctx.moveTo(xkiriprev, ykiriprev);
      ctx.lineTo(xkananprev, ykananprev);
      ctx.stroke();

      const dx = xkananprev - xkiriprev;
      const dy = ykananprev - ykiriprev;
      const derajat = (Math.atan2(Math.abs(dy), Math.abs(dx)) * 180) / Math.PI;

      let status = "OK";
      const batasSudut = parseFloat($("#iAngleTol").val());
      if (!Number.isNaN(batasSudut) && derajat > batasSudut) {
        status = "invalid";
      }

      resolve([derajat, status]);
    };

    img.onerror = () => {
      const pesanError = `Gagal memuat gambar: RC/${filenames[i]}`;
      hasil.textContent = pesanError;
      reject(new Error(pesanError));
    };
  });
}

 async function prosesDanTampilkan() {
  // Tunggu hingga pemrosesan gambar & perhitungan sudut selesai
        const [nilaiAngleTol, statusSudut] = await sudut();

        const sudutBulat = nilaiAngleTol.toFixed(2);
        const namaFile = filenames[i];

        // 1. Tampilkan hasil ke elemen HTML
        $("#hasilSudut").text(`Sudut: ${sudutBulat}° — Status: ${statusSudut}`);

        // 2. Tambahkan baris baru ke tabel menggunakan jQuery
        const $tr = $("<tr></tr>");
        $tr.append($("<td></td>").text(`${i+1}`));
        $tr.append($("<td></td>").html(`<a href="http://localhost/scanning/GAMBAR/${filenames[i]}">${filenames[i]}</a>`));
        $tr.append($("<td></td>").text(`${sudutBulat}°`));
        $tr.append($("<td></td>").text(`${statusSudut}`));
        $("#tblRekap tbody").append($tr);
       
}

          

// Cara memanggilnya:
// const [nilaiAngleTol, statusSudut] = await sudut();
$('#saveBtn').on('click', function() {  
    console.log("SETTING SAVED");
    // myFile="setting.txt";
    $.ajax({
        url: "setting.php",  
        type: "POST",
        data: $('#setting_form').serialize(),
        cache: false,
        success: function(data) {
                console.log(data);                
                alert("INDEX[440]: Setting was saved successfully");
        }
    })
    
    .fail(function(jqXHR, textStatus, errorThrown) {
        var f = "error.log";
        var errDetail = "ERROR: ADC[2736] Can not add data | status=" + jqXHR.status + " (" + textStatus + ") | " + errorThrown;
        writeTextFile(f, errDetail);
        console.error(errDetail, jqXHR.responseText);    
    });
    $("#saveBtn").prop("disabled", true);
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

$("#iRefColor").on("change", function() {
  console.log("Nilai baru warna acuan: ", $(this).val());
   $("#saveBtn").prop("disabled", false);
});



$("#iRefAreaInv").on("change", function() {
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




$("#trStickerColor").on("click", function() {
  //  alert("TD CHECKED");
   $('#radioColor0').prop('checked', true);
});


$("#trStickerAreaInv").on("click", function() {
  //  alert("TD CHECKED");
   $('#radioColor1').prop('checked', true);
});
$("#trRefColor").on("click", function() {
  //  alert("TD CHECKED");
   $('#radioColor2').prop('checked', true);
});
$("#trRefAreaInv").on("click", function() {
  //  alert("TD CHECKED");
   $('#radioColor3').prop('checked', true);
});
// let fileHandle = null;

// async function pickFileTxt() {
//   // Pengguna memilih file.txt yang sudah ada (atau membuat baru)
//   const [handle] = await window.showOpenFilePicker({
//     types: [{
//       description: "Text Files",
//       accept: { "text/plain": [".txt"] }
//     }],
//     multiple: false
//   });
//   fileHandle = handle;
// }

// async function appendToPickedFile(textToAppend) {
//   if (!fileHandle) {
//     await pickFileTxt();
//   }

//   // Baca isi file saat ini agar bisa di-append
//   const file = await fileHandle.getFile();
//   const currentText = await file.text();

//   // Tulis kembali isi lama + teks baru
//   const writable = await fileHandle.createWritable();
//   await writable.write(currentText + textToAppend + "\n");
//   await writable.close();
// }

// // Contoh: klik tombol untuk me-append ke file.txt yang dipilih
// // await appendToPickedFile("Data baru masuk");
// // Contoh meniru mode append ("a") menggunakan localStorage + download file.txt
// function appendAndDownloadTxt(newLine) {
//   const storageKey = "isi_file_txt";
//   const existingContent = localStorage.getItem(storageKey) || "";
//   const updatedContent = existingContent + newLine + "\n";

//   // Simpan progres di browser
//   localStorage.setItem(storageKey, updatedContent);

//   // Unduh sebagai file.txt
//   const blob = new Blob([updatedContent], { type: "text/plain;charset=utf-8" });
//   const url = URL.createObjectURL(blob);
//   const a = document.createElement("a");
//   a.href = url;
//   a.download = "setting.txt";
//   document.body.appendChild(a);
//   a.click();
//   document.body.removeChild(a);
//   URL.revokeObjectURL(url);
// }

// // Pemanggilan pertama dan kedua akan menumpuk isinya
// appendAndDownloadTxt("Baris pertama");
// appendAndDownloadTxt("Baris kedua");

// const canvas = document.getElementById('kanvas');
// const ctx = canvas.getContext('2d');

let isDrawing = false;
let xStart = 0, yStart = 0;
let xEnd = 0, yEnd = 0;

let savedImageData = null;
let dashOffset = 0;
let animationId = null;

function drawSelection() {
  if (!savedImageData) return;

  ctx.putImageData(savedImageData, 0, 0);

  const x = Math.min(xStart, xEnd);
  const y = Math.min(yStart, yEnd);
  const w = Math.abs(xEnd - xStart);
  const h = Math.abs(yEnd - yStart);

  if (w === 0 || h === 0) return;

  ctx.save();
  ctx.fillStyle = 'rgba(0, 123, 255, 0.08)';
  ctx.fillRect(x, y, w, h);

  ctx.lineWidth = 1;

  // Lapisan putih solid
  ctx.setLineDash([]);
  ctx.strokeStyle = '#ffffff';
  ctx.strokeRect(x, y, w, h);

  // Lapisan hitam putus-putus berjalan
  ctx.setLineDash([6, 4]);
  ctx.lineDashOffset = -dashOffset;
  ctx.strokeStyle = '#000000';
  ctx.strokeRect(x, y, w, h);
  ctx.restore();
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

canvas.addEventListener('mousedown', (e) => {
  if (animationId) {
    cancelAnimationFrame(animationId);
    animationId = null;
  }

  if (savedImageData) {
    ctx.putImageData(savedImageData, 0, 0);
  } else {
    savedImageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
  }

  const pos = getCanvasPos(e);
  xStart = xEnd = pos.x;
  yStart = yEnd = pos.y;
  isDrawing = true;

  animationId = requestAnimationFrame(animate);
});

canvas.addEventListener('mousemove', (e) => {
  if (!isDrawing) return;
  const pos = getCanvasPos(e);
  xEnd = pos.x;
  yEnd = pos.y;
});

canvas.addEventListener('mouseup', (e) => {
  if (!isDrawing) return;
  isDrawing = false;

  const pos = getCanvasPos(e);
  xEnd = pos.x;
  yEnd = pos.y;

  // Jika hanya diklik tanpa drag, hentikan animasi & kembalikan canvas
  if (xStart === xEnd || yStart === yEnd) {
    cancelAnimationFrame(animationId);
    animationId = null;
    ctx.putImageData(savedImageData, 0, 0);
    return;
  }

  console.log('Titik:', { xStart, yStart, xEnd, yEnd });
  
 

  if ($('#radioColor1').is(':checked')) {
            $("#iStickerAreaInv").val(`{"xStart":${Math.round(xStart)},"yStart":${Math.round(yStart)},"xEnd":${Math.round(xEnd)},"yEnd":${Math.round(yEnd)}}`).trigger("change");
            $('#divStickerAreaInv').html(`rect(${Math.round(xStart)},${Math.round(yStart)},${Math.round(xEnd)},${Math.round(yEnd)})`);
        
        } 
        if ($('#radioColor3').is(':checked')) {
            $("#iRefAreaInv").val(`{"xStart":${Math.round(xStart)},"yStart":${Math.round(yStart)},"xEnd":${Math.round(xEnd)},"yEnd":${Math.round(yEnd)}}`).trigger("change");
            $('#divRefAreaInv').html(`rect(${Math.round(xStart)},${Math.round(yStart)},${Math.round(xEnd)},${Math.round(yEnd)})`);
        }

});


 </script>
  
</body>
</html>

    
   </html>
