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

include "../koneksi.php";

$user_id = mysqli_real_escape_string($koneksi, $_SESSION['id']);
$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM laporan_bencana WHERE user_id='$user_id'"));
$diproses = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM laporan_bencana WHERE user_id='$user_id' AND status_penanganan='Diproses'"));
$selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM laporan_bencana WHERE user_id='$user_id' AND status_penanganan='Selesai'"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-success shadow-sm">
    <div class="container flex-column flex-sm-row align-items-start align-items-sm-center">
        <span class="navbar-brand fw-bold mb-2 mb-sm-0">
            <i class="bi bi-people-fill"></i> Dashboard Warga
        </span>
        <div class="d-flex align-items-center justify-content-between w-100 w-sm-auto gap-2">
            <span class="text-white small">
                Halo, <b><?= htmlspecialchars($_SESSION['nama']); ?></b>
            </span>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<?php if(isset($_GET['pesan']) && $_GET['pesan']=="sukses"){ ?>
<div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show">
        <strong>Berhasil!</strong> Laporan berhasil dikirim.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php } ?>

<div class="container mt-4">
    <div class="alert alert-primary shadow-sm">
        <h3>Selamat Datang Warga</h3>
        <p class="mb-1">Nama : <b><?= htmlspecialchars($_SESSION['nama']); ?></b></p>
        <p class="mb-3">Role : <b><?= htmlspecialchars($_SESSION['role']); ?></b></p>
        <hr>
        <div class="d-flex gap-2 flex-wrap mt-3">
            <a href="buat_laporan.php" class="btn btn-success">+ Buat Laporan</a>
            <a href="laporan_saya.php" class="btn btn-primary">Laporan Saya</a>
            <a href="../bencana_bmkg.php" class="btn btn-danger">Data BMKG</a>
            <a href="../posko.php" class="btn btn-info text-white">Informasi Posko</a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white fw-bold">
            Informasi Umum Kesiapsiagaan
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <h5 class="fw-bold text-success">Nomor Penting</h5>
                    <p class="mb-1">Darurat Nasional: <b class="text-danger">112</b></p>
                    <p class="mb-1">Ambulans: <b>119</b></p>
                    <p class="mb-0">Pemadam Kebakaran: <b>113</b></p>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold text-success">Tas Siaga</h5>
                    <p class="mb-1">Siapkan dokumen penting, obat pribadi, air minum, makanan ringan, senter, peluit, dan power bank.</p>
                    <p class="mb-0">Letakkan di tempat yang mudah dijangkau keluarga.</p>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold text-success">Saat Terjadi Bencana</h5>
                    <p class="mb-1">Utamakan keselamatan diri, bantu anak/lansia/disabilitas, lalu ikuti arahan petugas.</p>
                    <p class="mb-0">Cek halaman posko untuk tujuan evakuasi terdekat.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-6 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="text-muted small">Total Laporan Saya</div>
                    <h2 class="mb-0 fw-bold"><?= $total['jumlah']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="text-muted small">Sedang Diproses</div>
                    <h2 class="mb-0 fw-bold"><?= $diproses['jumlah']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="text-muted small">Selesai</div>
                    <h2 class="mb-0 fw-bold"><?= $selesai['jumlah']; ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
