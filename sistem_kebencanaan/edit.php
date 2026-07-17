<?php

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM laporan_bencana WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Laporan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-5">
<form action="proses/update.php" method="POST">

<input type="hidden"
       name="id"
       value="<?= $row['id']; ?>">

<div class="mb-3">
    <label>Nama Pelapor</label>
    <input type="text"
           name="nama_pelapor"
           value="<?= $row['nama_pelapor']; ?>"
           class="form-control">
</div>

<div class="mb-3">
    <label>Jenis Bencana</label>
    <input type="text"
           name="jenis_bencana"
           value="<?= $row['jenis_bencana']; ?>"
           class="form-control">
</div>

<div class="mb-3">
    <label>Lokasi Wilayah</label>
    <input type="text"
           name="lokasi_wilayah"
           value="<?= $row['lokasi_wilayah']; ?>"
           class="form-control">
</div>

<div class="mb-3">
    <label>Deskripsi</label>
    <textarea
        name="deskripsi"
        class="form-control"
        rows="4"><?= $row['deskripsi']; ?></textarea>
</div>

<div class="mb-3">
    <label>Status Darurat</label>

    <select name="status_darurat"
            class="form-select">

        <option value="Rendah"
        <?= ($row['status_darurat']=="Rendah") ? "selected" : ""; ?>>
        Rendah
        </option>

        <option value="Sedang"
        <?= ($row['status_darurat']=="Sedang") ? "selected" : ""; ?>>
        Sedang
        </option>

        <option value="Tinggi"
        <?= ($row['status_darurat']=="Tinggi") ? "selected" : ""; ?>>
        Tinggi
        </option>

    </select>
</div>

<div class="mb-3">
    <label>Tanggal Lapor</label>

    <input type="datetime-local"
           name="tanggal_lapor"
           value="<?= date('Y-m-d\TH:i', strtotime($row['tanggal_lapor'])); ?>"
           class="form-control">
</div>

<button class="btn btn-primary">
    Update Data
</button>

<a href="dashboard.php"
   class="btn btn-secondary">
   Kembali
</a>

</form>