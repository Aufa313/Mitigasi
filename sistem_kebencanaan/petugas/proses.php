<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit();
}

if($_SESSION['role'] != "petugas"){
    header("Location: ../login.php?pesan=aksesditolak");
    exit();
}

include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM laporan_bencana
     WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Proses Laporan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning text-dark">

<h3>Proses Laporan Bencana</h3>

</div>

<div class="card-body">

<form action="update_status.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $row['id']; ?>">

<div class="mb-3">

<label class="form-label">Nama Pelapor</label>

<input
type="text"
class="form-control"
value="<?= $row['nama_pelapor']; ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">Jenis Bencana</label>

<input
type="text"
class="form-control"
value="<?= $row['jenis_bencana']; ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">Lokasi Wilayah</label>

<input
type="text"
class="form-control"
value="<?= $row['lokasi_wilayah']; ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">Deskripsi</label>

<textarea
class="form-control"
rows="4"
readonly><?= $row['deskripsi']; ?></textarea>

</div>
<div class="mb-3">

<label class="form-label">Foto Laporan</label>

<?php if(!empty($row['foto'])){ ?>
    <div class="mt-2">
        <a href="../<?= htmlspecialchars($row['foto']); ?>" target="_blank">
            <img src="../<?= htmlspecialchars($row['foto']); ?>" alt="Foto laporan" class="img-fluid rounded" style="max-height:220px;">
        </a>
    </div>
<?php } else { ?>
    <div class="form-control-plaintext text-muted">Tidak ada foto lampiran.</div>
<?php } ?>

</div>

<div class="mb-3">

<label class="form-label">Status Darurat</label>

<select
name="status_darurat"
class="form-select">

<option value="Rendah"
<?= $row['status_darurat']=="Rendah" ? "selected" : ""; ?>>
Rendah
</option>

<option value="Sedang"
<?= $row['status_darurat']=="Sedang" ? "selected" : ""; ?>>
Sedang
</option>

<option value="Tinggi"
<?= $row['status_darurat']=="Tinggi" ? "selected" : ""; ?>>
Tinggi
</option>

</select>

</div>

<!-- STATUS DARURAT -->

<div class="mb-3">



<!-- STATUS PENANGANAN -->

<div class="mb-3">

<label class="form-label">Status Penanganan</label>

<select
name="status_penanganan"
class="form-select">

<option value="Menunggu Verifikasi"
<?= $row['status_penanganan']=="Menunggu Verifikasi" ? "selected" : ""; ?>>
Menunggu Verifikasi
</option>

<option value="Diproses"
<?= $row['status_penanganan']=="Diproses" ? "selected" : ""; ?>>
Diproses
</option>

<option value="Selesai"
<?= $row['status_penanganan']=="Selesai" ? "selected" : ""; ?>>
Selesai
</option>

</select>

</div>

<button class="btn btn-success">

Simpan Perubahan

</button>

<a href="laporan.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>

</html>