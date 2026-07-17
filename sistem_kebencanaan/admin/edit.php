<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit();
}

if($_SESSION['role'] != "admin"){
    header("Location: ../login.php?pesan=aksesditolak");
    exit();
}

include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM laporan_bencana WHERE id='$id'");

$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Laporan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>Edit Status Laporan</h3>

</div>

<div class="card-body">

<form action="../proses/update.php" method="POST">

<input type="hidden"
name="id"
value="<?= $row['id']; ?>">

<div class="mb-3">

<label>Nama Pelapor</label>

<input
type="text"
class="form-control"
value="<?= $row['nama_pelapor']; ?>"
readonly>

</div>

<div class="mb-3">

<label>Jenis Bencana</label>

<input
type="text"
class="form-control"
value="<?= $row['jenis_bencana']; ?>"
readonly>

</div>

<div class="mb-3">

<label>Lokasi</label>

<input
type="text"
class="form-control"
value="<?= $row['lokasi_wilayah']; ?>"
readonly>

</div>

<div class="mb-3">
    <label class="form-label fw-bold">Status Darurat</label>
    <select name="status_darurat" class="form-select">
        <option value="Rendah" <?= $row['status_darurat']=="Rendah"?"selected":""; ?>>Rendah</option>
        <option value="Sedang" <?= $row['status_darurat']=="Sedang"?"selected":""; ?>>Sedang</option>
        <option value="Tinggi" <?= $row['status_darurat']=="Tinggi"?"selected":""; ?>>Tinggi</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label fw-bold">Status Penanganan</label>
    <select name="status_penanganan" class="form-select">
        <option value="Menunggu Verifikasi" <?= $row['status_penanganan']=="Menunggu Verifikasi"?"selected":""; ?>>Menunggu Verifikasi</option>
        <option value="Diproses" <?= $row['status_penanganan']=="Diproses"?"selected":""; ?>>Diproses</option>
        <option value="Selesai" <?= $row['status_penanganan']=="Selesai"?"selected":""; ?>>Selesai</option>
    </select>
</div>

<div class="mb-4">
    <label class="form-label fw-bold">Deskripsi Laporan</label>
    <textarea class="form-control" rows="3" readonly><?= htmlspecialchars($row['deskripsi']); ?></textarea>
</div>

<button class="btn btn-success px-4">
    Update
</button>

<a href="dashboard.php" class="btn btn-secondary px-4">
    Kembali
</a>

</form>

</div>

</div>

</div>

</body>

</html>