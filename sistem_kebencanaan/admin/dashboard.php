<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit();
}

if($_SESSION['role'] != "admin"){
    echo "
    <script>
        alert('Akses ditolak!');
        window.location='../login.php';
    </script>
    ";
    exit();
}

include '../koneksi.php';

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

$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM laporan_bencana"));
$tinggi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM laporan_bencana WHERE status_darurat='Tinggi'"));
$diproses = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM laporan_bencana WHERE status_penanganan='Diproses'"));
$selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM laporan_bencana WHERE status_penanganan='Selesai'"));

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
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body style="background-color:#f5f7fa;">

<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container flex-column flex-sm-row align-items-start align-items-sm-center">
        <span class="navbar-brand fw-bold mb-2 mb-sm-0">
            <i class="bi bi-cloud-lightning-rain-fill"></i>
            Sistem Kebencanaan (Admin)
        </span>

        <div class="d-flex align-items-center justify-content-between w-100 w-sm-auto gap-2">
            <span class="text-white small">
                Halo, <b><?= htmlspecialchars($_SESSION['nama']); ?></b>
            </span>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<?php if(isset($_GET['pesan'])) { ?>
<div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($_GET['pesan']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php } ?>

<div class="container mt-4">
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="card bg-primary text-white shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="small">Total Laporan</div>
                    <h2 class="mb-0 fw-bold"><?= $total['jumlah']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-danger text-white shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="small">Darurat Tinggi</div>
                    <h2 class="mb-0 fw-bold"><?= $tinggi['jumlah']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-warning text-dark shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="small">Sedang Diproses</div>
                    <h2 class="mb-0 fw-bold"><?= $diproses['jumlah']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-success text-white shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="small">Selesai</div>
                    <h2 class="mb-0 fw-bold"><?= $selesai['jumlah']; ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-4">
    <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-center gap-3 mb-3">
        <h2 class="mb-0">Dashboard Admin</h2>
        <div class="d-flex gap-2 flex-wrap">
            <a href="../bencana_bmkg.php" class="btn btn-danger btn-sm px-3 py-2">
                <i class="bi bi-broadcast"></i>
                Data BMKG
            </a>
            <a href="posko.php" class="btn btn-info text-white btn-sm px-3 py-2">
                <i class="bi bi-geo-alt"></i>
                Posko
            </a>
            <a href="relawan.php" class="btn btn-dark btn-sm px-3 py-2">
                <i class="bi bi-people"></i>
                Relawan
            </a>
        </div>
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
        <table class="table table-bordered table-striped table-hover align-middle">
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
                    <th>Aksi</th>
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
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="../proses/hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>

            <?php if(mysqli_num_rows($data) == 0){ ?>
                <tr>
                    <td colspan="10" class="text-center text-muted">Tidak ada laporan yang sesuai filter.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<footer class="text-center mt-5 mb-3">
    <hr>
    <p>Web Programming - Sistem Pemantauan Kebencanaan dan Mitigasi Wilayah</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
