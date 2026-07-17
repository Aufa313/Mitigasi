<?php
session_start();

if(!isset($_SESSION['username'])){

    header("Location: ../login.php");
    exit();

}

if($_SESSION['role'] != "warga"){

    header("Location: ../login.php?pesan=aksesditolak");
    exit();

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Buat Laporan Bencana</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>Buat Laporan Bencana</h3>

</div>

<div class="card-body">

<form action="../proses/simpan.php"
method="POST"
enctype="multipart/form-data"
onsubmit="return validasiForm()">

<div class="mb-3">

<label>Nama Pelapor</label>

<input
type="text"
name="nama_pelapor"
id="nama_pelapor"
class="form-control"
value="<?= $_SESSION['nama']; ?>"
readonly>

</div>

<div class="mb-3">

<label>Jenis Bencana</label>

<input
type="text"
name="jenis_bencana"
id="jenis_bencana"
class="form-control">

</div>

<div class="mb-3">

<label>Lokasi Wilayah</label>

<input
type="text"
name="lokasi_wilayah"
id="lokasi_wilayah"
class="form-control">

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
id="deskripsi"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Foto Bukti / Kondisi Lokasi (opsional)</label>

<input type="file" name="foto" id="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
<p class="form-text">Format yang didukung: JPG, PNG, WEBP. Ukuran maksimal disesuaikan dengan server.</p>

</div>

<div class="mb-3">

<label>Status Darurat</label>

<select
name="status_darurat"
id="status_darurat"
class="form-select">

<option value="">Pilih Status</option>

<option>Rendah</option>
<option>Sedang</option>
<option>Tinggi</option>

</select>

</div>

<button class="btn btn-success">

Simpan Laporan

</button>

<a href="dashboard.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

<script>

function validasiForm(){

let jenis=document.getElementById("jenis_bencana").value;
let lokasi=document.getElementById("lokasi_wilayah").value;
let deskripsi=document.getElementById("deskripsi").value;
let status=document.getElementById("status_darurat").value;

if(
jenis==""||
lokasi==""||
deskripsi==""||
status==""
){

alert("Semua data wajib diisi!");
return false;

}

return true;

}

</script>

</body>
</html>