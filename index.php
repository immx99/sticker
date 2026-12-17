<?php
if (empty(session_id()) || !isset($_SESSION)) {
  include "connection.php";
  session_start();
  $sql="select STICKER_COLOR, STICKER_COLOR_TOL, REF_COLOR, REF_COLOR_TOL, ANGLE_TOL from SETTING
        where ACCOUNT='ADMIN' order by ID desc limit 1";
  // echo $sql;
  $result = $conn->query($sql);
    while($row = $result->fetch_assoc()) {
        $stickerColor=$row["STICKER_COLOR"];
        $stickerColorTol=$row["STICKER_COLOR_TOL"];
        $refColor=$row["REF_COLOR"];
        $refColorTol=$row["REF_COLOR_TOL"];
        $angleTol=$row["ANGLE_TOL"];
    } 
    $_SESSION["sticker-color"]=$stickerColor;
    $_SESSION["sticker-color-tol"]=$stickerColorTol;
    $_SESSION["ref-color"]=$refColor;
    $_SESSION["ref-color-tol"]=$refColorTol;
    $_SESSION["angle-tol"]=$angleTol;
} else {
    $stickerColor=$_SESSION["STICKER_COLOR"];
    $stickerColorTol=$_SESSION["STICKER_COLOR_TOL"];
    $refColor=$_SESSION["REF_COLOR"];
    $refColorTol=$_SESSION["REF_COLOR_TOL"];
    $angleTol=$_SESSION["ANGLE_TOL"];
  }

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
                     
                      <tr>
                        <td><input class="form-check-input ms-2" value=0 type="radio" name="radioWarna" id="radioWarna0" checked></td>
                        <td><label for="lblStickerColor" class="form-control">Warna Stiker</label></td>
                        <td><input id="iStickerColor" hidden name="iStickerColor" type="text" value="<?=$stickerColor?>" class="form-control" style="text-align: right;">             
                        <div id="divStickerColor" style="text-align: right;"><?=$stickerColor?><span style="display:inline-block;width:14px;height:14px;background:<?=$stickerColor?> ;border:1px solid #000;vertical-align:middle;"></span></div></td>
                      </tr>
                      <tr>
                        <td colspan="2"><label for="lTolWarnaSticker" class="form-control">Toleransi Warna Stiker</label></td>
                        <td><input id="iStickerColorTol" name="iStickerColorTol" type="text" class="form-control" style="text-align: right;" value="<?=$stickerColorTol?>"></td>
                      </tr>
                      <tr>
                        <td><input class="form-check-input ms-2" value=0 type="radio" name="radioWarna" id="radioWarna1"></td>
                        <td><label for="lblRefColor" class="form-control">Warna Acuan</label></td>
                        <td><input id="iRefColor" hidden name="iRefColor" type="text" value="<?=$refColor?>" class="form-control" style="text-align: right;">                
                          <div id="divRefColor" style="text-align: right;"><?=$refColor?><span style="display:inline-block;width:14px;height:14px;background:<?=$refColor?>;border:1px solid #000;vertical-align:middle;"></span></div></td>
                      </tr>
                       <tr>
                        <td colspan="2"><label for="lRefColorTol" class="form-control">Toleransi Warna Acuan</label></td>
                        <td><input id="iRefColorTol" name="iRefColorTol" class="form-control" style="text-align: right;" value=<?=$refColorTol?>></td>
                      </tr>
                       <tr>
                        <td colspan="2"><label class="form-control" >Toleransi Sudut</label></td>
                        <td ><input id="iAngleTol" name="iAngleTol" class="form-control" style="text-align: right;" value=<?=$angleTol?>></td>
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
            <li class="page-item disabled" id="liprev"><a class="page-link" href="javascript:void(0)" onclick="prev()">Previous</a></li>
            <li class="page-item disabled" id="liprev"><a class="page-link" href="javascript:void(0)" onclick="prev()">Process</a></li>
            <li class="page-item" id="linext"><a class="page-link" href="javascript:void(0)" onclick="next()">Next</a></li>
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
      // try {
      //   await next();
      // } catch (err) {
      //   console.error("Terjadi kesalahan saat memproses gambar:", err);
      // }

          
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
        if ($('#radioWarna0').is(':checked')) {
            $("#iStickerColor").val(`${hex}`).trigger("change");
            document.getElementById('divStickerColor').innerHTML=`${hex}<span style="display:inline-block;width:14px;height:14px;background:${hex};border:1px solid #000;vertical-align:middle;"></span>`;
        
          } else {
            $("#iRefColor").val(`${hex}`).trigger("change");
            document.getElementById('divRefColor').innerHTML=`${hex}<span style="display:inline-block;width:14px;height:14px;background:${hex};border:1px solid #000;vertical-align:middle;"></span>`;
        }
       
      });
        
   
   
    function prev() {
        // alert (filenames[i]);
       
        if (i==0) {
           $("#liprev").addClass("disabled");         
        } else {
            $("#linext").removeClass("disabled");
        }
       
        $("#linext").removeClass("disabled");
        $("#lblGambar").html(filenames[i]);
        i--;
      };

  async function next() {


  // Cegah indeks melebihi batas array filenames
  if (i >= filenames.length) {
    i = filenames.length;
    $("#linext").addClass("disabled");
    return;
  }

  try {
    await prosesDanTampilkan();
  } catch (err) {
    console.error("Terjadi kesalahan saat memproses gambar:", err);
  }

  // Atur status tombol prev / next
  if (i <= 0) {
    $("#liprev").addClass("disabled");
  } else {
    $("#liprev").removeClass("disabled");
  }

  if (i >= filenames.length - 1 || i === 5) {
    $("#linext").addClass("disabled");
  } else {
    $("#linext").removeClass("disabled");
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


$("#iRefColor").on("change", function() {
  console.log("Nilai baru warna acuan: ", $(this).val());
   $("#saveBtn").prop("enabled", true);
});

$("#iStickerColorTol").on("change", function() {
  console.log("Nilai baru warna acuan: ", $(this).val());
   $("#saveBtn").prop("enabled", true);
});

$("#iRefColorTol").on("change", function() {
  console.log("Nilai baru warna acuan: ", $(this).val());
   $("#saveBtn").prop("enabled", true);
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

 </script>
  
</body>
</html>

    
   </html>
