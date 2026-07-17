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

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($koneksi, $_GET['keyword']) : '';
$status_darurat = isset($_GET['status_darurat']) ? mysqli_real_escape_string($koneksi, $_GET['status_darurat']) : '';
$status_penanganan = isset($_GET['status_penanganan']) ? mysqli_real_escape_string($koneksi, $_GET['status_penanganan']) : '';

$where = [];

if($keyword != ''){
    $where[] = "(nama_pelapor LIKE '%$keyword%' OR jenis_bencana LIKE '%$keyword%' OR lokasi_wilayah LIKE '%$keyword%')";
}

if($status_darurat != ''){
    $where[] = "status_darurat='$status_darurat'";
}

if($status_penanganan != ''){
    $where[] = "status_penanganan='$status_penanganan'";
}

$where_sql = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM laporan_bencana $where_sql ORDER BY id DESC"
);

function badgeDarurat($status){
    if($status == "Tinggi"){
        return '<span class="badge bg-danger">Tinggi</span>';
    }

    if($status == "Sedang"){
        return '<span class="badge bg-warning text-dark">Sedang</span>';
    }

    return '<span class="badge bg-success">Rendah</span>';
}

function tombolPenanganan($row){
    if($row['status_penanganan'] == "Diproses"){
        return '<a href="proses.php?id=' . $row['id'] . '" class="btn btn-warning btn-sm">Diproses</a>';
    }

    if($row['status_penanganan'] == "Selesai"){
        return '<a href="proses.php?id=' . $row['id'] . '" class="btn btn-success btn-sm">Selesai</a>';
    }

    return '<a href="proses.php?id=' . $row['id'] . '" class="btn btn-secondary btn-sm">Menunggu</a>';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Laporan Bencana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <?php if(isset($_GET['pesan']) && $_GET['pesan']=="berhasil"){ ?>
    <div class="alert alert-success alert-dismissible fade show">
        Status laporan berhasil diperbarui.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php } ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Semua Laporan Bencana</h2>
        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="keyword" class="form-control" placeholder="Cari pelapor, jenis, atau lokasi..." value="<?= htmlspecialchars($keyword); ?>">
        </div>
        <div class="col-md-3">
            <select name="status_darurat" class="form-select">
                <option value="">Semua Status Darurat</option>
                <option value="Rendah" <?= $status_darurat=="Rendah" ? "selected" : ""; ?>>Rendah</option>
                <option value="Sedang" <?= $status_darurat=="Sedang" ? "selected" : ""; ?>>Sedang</option>
                <option value="Tinggi" <?= $status_darurat=="Tinggi" ? "selected" : ""; ?>>Tinggi</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="status_penanganan" class="form-select">
                <option value="">Semua Status Penanganan</option>
                <option value="Menunggu Verifikasi" <?= $status_penanganan=="Menunggu Verifikasi" ? "selected" : ""; ?>>Menunggu Verifikasi</option>
                <option value="Diproses" <?= $status_penanganan=="Diproses" ? "selected" : ""; ?>>Diproses</option>
                <option value="Selesai" <?= $status_penanganan=="Selesai" ? "selected" : ""; ?>>Selesai</option>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-primary" type="submit">Filter</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Pelapor</th>
                    <th>Jenis Bencana</th>
                    <th>Lokasi</th>
                    <th>Deskripsi</th>
                    <th>Foto</th>
                    <th>Status Darurat</th>
                    <th>Tanggal</th>
                    <th>Penanganan</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;

            while($row = mysqli_fetch_assoc($data)){
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama_pelapor']); ?></td>
                    <td><?= htmlspecialchars($row['jenis_bencana']); ?></td>
                    <td><?= htmlspecialchars($row['lokasi_wilayah']); ?></td>
                    <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                    <td>
                        <?php if(!empty($row['foto'])){ ?>
                            <a href="../<?= htmlspecialchars($row['foto']); ?>" target="_blank">
                                <img src="../<?= htmlspecialchars($row['foto']); ?>" alt="Foto laporan" class="img-thumbnail" style="max-width:100px; max-height:70px;">
                            </a>
                        <?php } else { ?>
                            <span class="text-muted">-</span>
                        <?php } ?>
                    </td>
                    <td><?= badgeDarurat($row['status_darurat']); ?></td>
                    <td><?= htmlspecialchars($row['tanggal_lapor']); ?></td>
                    <td><?= tombolPenanganan($row); ?></td>
                </tr>
            <?php } ?>

            <?php if(mysqli_num_rows($data) == 0){ ?>
                <tr>
                    <td colspan="9" class="text-center text-muted">Tidak ada laporan yang sesuai filter.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
