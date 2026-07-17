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
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($koneksi, $_GET['keyword']) : '';
$status_darurat = isset($_GET['status_darurat']) ? mysqli_real_escape_string($koneksi, $_GET['status_darurat']) : '';
$status_penanganan = isset($_GET['status_penanganan']) ? mysqli_real_escape_string($koneksi, $_GET['status_penanganan']) : '';

$where = ["user_id='$user_id'"];

if($keyword != ''){
    $where[] = "(jenis_bencana LIKE '%$keyword%' OR lokasi_wilayah LIKE '%$keyword%' OR deskripsi LIKE '%$keyword%')";
}

if($status_darurat != ''){
    $where[] = "status_darurat='$status_darurat'";
}

if($status_penanganan != ''){
    $where[] = "status_penanganan='$status_penanganan'";
}

$where_sql = 'WHERE ' . implode(' AND ', $where);

$data = mysqli_query(
    $koneksi,
    "SELECT *
     FROM laporan_bencana
     $where_sql
     ORDER BY id DESC"
);

function badgeDarurat($status){
    if($status == "Tinggi"){
        return "<span class='badge bg-danger'>Tinggi</span>";
    }

    if($status == "Sedang"){
        return "<span class='badge bg-warning text-dark'>Sedang</span>";
    }

    return "<span class='badge bg-success'>Rendah</span>";
}

function badgePenanganan($status){
    if($status == "Diproses"){
        return "<span class='badge bg-warning text-dark'>Diproses</span>";
    }

    if($status == "Selesai"){
        return "<span class='badge bg-success'>Selesai</span>";
    }

    return "<span class='badge bg-secondary'>Menunggu Verifikasi</span>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Laporan Saya</h2>
        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="keyword" class="form-control" placeholder="Cari jenis, lokasi, atau deskripsi..." value="<?= htmlspecialchars($keyword); ?>">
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
                    <th>Penanganan</th>
                    <th>Tanggal</th>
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
                    <td><?= badgePenanganan($row['status_penanganan']); ?></td>
                    <td><?= htmlspecialchars($row['tanggal_lapor']); ?></td>
                </tr>
            <?php } ?>

            <?php if(mysqli_num_rows($data) == 0){ ?>
                <tr>
                    <td colspan="9" class="text-center text-muted">Belum ada laporan yang sesuai filter.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
