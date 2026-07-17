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
include "../includes/database_setup.php";

ensureOperationalTables($koneksi);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $aksi = $_POST['aksi'];

    if($aksi == 'tambah'){
        $nama = dbValue($koneksi, trim($_POST['nama']));
        $kontak = dbValue($koneksi, trim($_POST['kontak']));
        $keahlian = dbValue($koneksi, trim($_POST['keahlian']));
        $wilayah = dbValue($koneksi, trim($_POST['wilayah']));
        $kelompok = dbValue($koneksi, trim($_POST['kelompok']));
        $status = dbValue($koneksi, trim($_POST['status']));
        $catatan = dbValue($koneksi, trim($_POST['catatan']));

        mysqli_query(
            $koneksi,
            "INSERT INTO relawan_bencana
            (nama, kontak, keahlian, wilayah, kelompok, status, catatan)
            VALUES ('$nama', '$kontak', '$keahlian', '$wilayah', '$kelompok', '$status', '$catatan')"
        );
    }

    if($aksi == 'update'){
        $id = (int) $_POST['id'];
        $kelompok = dbValue($koneksi, trim($_POST['kelompok']));
        $status = dbValue($koneksi, trim($_POST['status']));
        $catatan = dbValue($koneksi, trim($_POST['catatan']));

        mysqli_query(
            $koneksi,
            "UPDATE relawan_bencana
             SET kelompok='$kelompok', status='$status', catatan='$catatan'
             WHERE id=$id"
        );
    }

    header("Location: relawan.php?pesan=berhasil");
    exit();
}

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($koneksi, trim($_GET['keyword'])) : '';
$kelompok = isset($_GET['kelompok']) ? mysqli_real_escape_string($koneksi, trim($_GET['kelompok'])) : '';
$wilayah = isset($_GET['wilayah']) ? mysqli_real_escape_string($koneksi, trim($_GET['wilayah'])) : '';
$status = isset($_GET['status']) ? mysqli_real_escape_string($koneksi, trim($_GET['status'])) : '';
$where = [];

if($keyword != ''){
    $where[] = "(nama LIKE '%$keyword%' OR kontak LIKE '%$keyword%' OR keahlian LIKE '%$keyword%')";
}

if($kelompok != ''){
    $where[] = "kelompok='$kelompok'";
}

if($wilayah != ''){
    $where[] = "wilayah='$wilayah'";
}

if($status != ''){
    $where[] = "status='$status'";
}

$whereSql = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';
$data = mysqli_query($koneksi, "SELECT * FROM relawan_bencana $whereSql ORDER BY kelompok ASC, nama ASC");
$kelompokOptions = mysqli_query($koneksi, "SELECT DISTINCT kelompok FROM relawan_bencana ORDER BY kelompok ASC");
$wilayahOptions = mysqli_query($koneksi, "SELECT DISTINCT wilayah FROM relawan_bencana ORDER BY wilayah ASC");
$statusOptions = mysqli_query($koneksi, "SELECT DISTINCT status FROM relawan_bencana ORDER BY status ASC");
$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM relawan_bencana"));
$aktif = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM relawan_bencana WHERE status='Aktif'"));
$siaga = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM relawan_bencana WHERE status='Siaga'"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Relawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Manajemen Relawan</span>
        <div>
            <a href="dashboard.php" class="btn btn-secondary btn-sm">Dashboard</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <?php if(isset($_GET['pesan'])){ ?>
    <div class="alert alert-success alert-dismissible fade show">
        Data relawan berhasil diperbarui.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php } ?>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Total Relawan</div>
                    <h2><?= $total['jumlah']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Aktif</div>
                    <h2><?= $aktif['jumlah']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Siaga</div>
                    <h2><?= $siaga['jumlah']; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">Tambah Relawan</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="aksi" value="tambah">

                        <div class="mb-3">
                            <label class="form-label">Nama Relawan</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kontak</label>
                            <input type="text" name="kontak" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keahlian</label>
                            <select name="keahlian" class="form-select" required>
                                <option value="">Pilih Keahlian</option>
                                <option>Evakuasi</option>
                                <option>Kesehatan</option>
                                <option>Logistik</option>
                                <option>Dapur Umum</option>
                                <option>Komunikasi</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Wilayah</label>
                            <input type="text" name="wilayah" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kelompok</label>
                            <input type="text" name="kelompok" class="form-control" placeholder="Contoh: Tim Evakuasi A" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option>Aktif</option>
                                <option>Siaga</option>
                                <option>Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <textarea name="catatan" class="form-control" rows="3"></textarea>
                        </div>

                        <button class="btn btn-success w-100">Simpan Relawan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-3">
                    <input type="text" name="keyword" class="form-control" placeholder="Cari relawan..." value="<?= htmlspecialchars($keyword); ?>">
                </div>
                <div class="col-md-3">
                    <select name="kelompok" class="form-select">
                        <option value="">Semua Kelompok</option>
                        <?php while($option = mysqli_fetch_assoc($kelompokOptions)){ ?>
                        <option value="<?= htmlspecialchars($option['kelompok']); ?>" <?= $kelompok==$option['kelompok'] ? "selected" : ""; ?>>
                            <?= htmlspecialchars($option['kelompok']); ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="wilayah" class="form-select">
                        <option value="">Wilayah</option>
                        <?php while($option = mysqli_fetch_assoc($wilayahOptions)){ ?>
                        <option value="<?= htmlspecialchars($option['wilayah']); ?>" <?= $wilayah==$option['wilayah'] ? "selected" : ""; ?>>
                            <?= htmlspecialchars($option['wilayah']); ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Status</option>
                        <?php while($option = mysqli_fetch_assoc($statusOptions)){ ?>
                        <option value="<?= htmlspecialchars($option['status']); ?>" <?= $status==$option['status'] ? "selected" : ""; ?>>
                            <?= htmlspecialchars($option['status']); ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Relawan</th>
                            <th>Keahlian</th>
                            <th>Wilayah</th>
                            <th>Kelompok</th>
                            <th>Status</th>
                            <th>Pengelompokan</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while($item = mysqli_fetch_assoc($data)){ ?>
                        <tr>
                            <td>
                                <b><?= htmlspecialchars($item['nama']); ?></b>
                                <div class="small text-muted"><?= htmlspecialchars($item['kontak']); ?></div>
                            </td>
                            <td><?= htmlspecialchars($item['keahlian']); ?></td>
                            <td><?= htmlspecialchars($item['wilayah']); ?></td>
                            <td><?= htmlspecialchars($item['kelompok']); ?></td>
                            <td>
                                <?php if($item['status'] == 'Aktif'){ ?>
                                <span class="badge bg-success">Aktif</span>
                                <?php }elseif($item['status'] == 'Siaga'){ ?>
                                <span class="badge bg-warning text-dark">Siaga</span>
                                <?php }else{ ?>
                                <span class="badge bg-secondary">Tidak Aktif</span>
                                <?php } ?>
                            </td>
                            <td>
                                <form method="POST" class="row g-1">
                                    <input type="hidden" name="aksi" value="update">
                                    <input type="hidden" name="id" value="<?= $item['id']; ?>">
                                    <div class="col-md-4">
                                        <input type="text" name="kelompok" class="form-control form-control-sm" value="<?= htmlspecialchars($item['kelompok']); ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <select name="status" class="form-select form-select-sm">
                                            <option <?= $item['status']=='Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                            <option <?= $item['status']=='Siaga' ? 'selected' : ''; ?>>Siaga</option>
                                            <option <?= $item['status']=='Tidak Aktif' ? 'selected' : ''; ?>>Tidak Aktif</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="catatan" class="form-control form-control-sm" value="<?= htmlspecialchars($item['catatan']); ?>">
                                    </div>
                                    <div class="col-md-2 d-grid">
                                        <button class="btn btn-success btn-sm">Update</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>

                    <?php if(mysqli_num_rows($data) == 0){ ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada data relawan.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
