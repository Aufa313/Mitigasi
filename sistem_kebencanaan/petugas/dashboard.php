<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php?pesan=aksesditolak");
    exit();
}

if($_SESSION['role'] != "petugas"){
    header("Location: ../login.php?pesan=aksesditolak");
    exit();
}

include "../koneksi.php";

$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM laporan_bencana"));
$menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM laporan_bencana WHERE status_penanganan='Menunggu Verifikasi'"));
$diproses = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM laporan_bencana WHERE status_penanganan='Diproses'"));
$tinggi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM laporan_bencana WHERE status_darurat='Tinggi'"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-warning shadow-sm">
    <div class="container flex-column flex-sm-row align-items-start align-items-sm-center">
        <span class="navbar-brand text-dark fw-bold mb-2 mb-sm-0">
            <i class="bi bi-shield-fill-exclamation"></i> Dashboard Petugas
        </span>
        <div class="d-flex align-items-center justify-content-between w-100 w-sm-auto gap-2">
            <span class="text-dark small">
                Halo, <b><?= htmlspecialchars($_SESSION['nama']); ?></b>
            </span>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="alert alert-warning shadow-sm">
        <h3>Selamat Datang Petugas</h3>
        <p class="mb-1">Nama : <b><?= htmlspecialchars($_SESSION['nama']); ?></b></p>
        <p class="mb-3">Role : <b><?= htmlspecialchars($_SESSION['role']); ?></b></p>
        <hr>
        <div class="d-flex gap-2 flex-wrap mt-3">
            <a href="laporan.php" class="btn btn-primary">Lihat Semua Laporan</a>
            <a href="logistik.php" class="btn btn-dark">Informasi Logistik</a>
            <a href="../bencana_bmkg.php" class="btn btn-danger">Data BMKG</a>
            <a href="../posko.php" class="btn btn-success">Informasi Posko</a>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="text-muted small">Total Laporan</div>
                    <h2 class="mb-0 fw-bold"><?= $total['jumlah']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="text-muted small">Menunggu</div>
                    <h2 class="mb-0 fw-bold"><?= $menunggu['jumlah']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="text-muted small">Diproses</div>
                    <h2 class="mb-0 fw-bold"><?= $diproses['jumlah']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="text-muted small">Darurat Tinggi</div>
                    <h2 class="mb-0 fw-bold"><?= $tinggi['jumlah']; ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</body>
</html>
