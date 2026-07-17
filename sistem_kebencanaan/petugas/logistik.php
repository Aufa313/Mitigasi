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
include "../includes/database_setup.php";

ensureOperationalTables($koneksi);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $aksi = $_POST['aksi'];

    if($aksi == 'tambah'){
        $nama = dbValue($koneksi, trim($_POST['nama']));
        $kategori = dbValue($koneksi, trim($_POST['kategori']));
        $jumlah = (int) $_POST['jumlah'];
        $satuan = dbValue($koneksi, trim($_POST['satuan']));
        $lokasi = dbValue($koneksi, trim($_POST['lokasi']));
        $batas = (int) $_POST['batas_minimum'];
        $keterangan = dbValue($koneksi, trim($_POST['keterangan']));

        mysqli_query(
            $koneksi,
            "INSERT INTO logistik_bencana
            (nama, kategori, jumlah, satuan, lokasi, batas_minimum, keterangan)
            VALUES ('$nama', '$kategori', $jumlah, '$satuan', '$lokasi', $batas, '$keterangan')"
        );
    }

    if($aksi == 'update_stok'){
        $id = (int) $_POST['id'];
        $jumlah = (int) $_POST['jumlah'];
        $lokasi = dbValue($koneksi, trim($_POST['lokasi']));
        $keterangan = dbValue($koneksi, trim($_POST['keterangan']));

        mysqli_query(
            $koneksi,
            "UPDATE logistik_bencana
             SET jumlah=$jumlah, lokasi='$lokasi', keterangan='$keterangan'
             WHERE id=$id"
        );
    }

    header("Location: logistik.php?pesan=berhasil");
    exit();
}

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($koneksi, trim($_GET['keyword'])) : '';
$kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($koneksi, trim($_GET['kategori'])) : '';
$where = [];

if($keyword != ''){
    $where[] = "(nama LIKE '%$keyword%' OR lokasi LIKE '%$keyword%' OR keterangan LIKE '%$keyword%')";
}

if($kategori != ''){
    $where[] = "kategori='$kategori'";
}

$whereSql = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';
$data = mysqli_query($koneksi, "SELECT * FROM logistik_bencana $whereSql ORDER BY kategori ASC, nama ASC");
$kategoriOptions = mysqli_query($koneksi, "SELECT DISTINCT kategori FROM logistik_bencana ORDER BY kategori ASC");
$totalItem = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM logistik_bencana"));
$stokRendah = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM logistik_bencana WHERE jumlah <= batas_minimum"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Logistik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-warning">
    <div class="container">
        <span class="navbar-brand text-dark">Informasi Logistik</span>
        <div>
            <a href="dashboard.php" class="btn btn-secondary btn-sm">Dashboard</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <?php if(isset($_GET['pesan'])){ ?>
    <div class="alert alert-success alert-dismissible fade show">
        Data logistik berhasil diperbarui.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php } ?>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Total Jenis Logistik</div>
                    <h2><?= $totalItem['jumlah']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Stok Rendah</div>
                    <h2><?= $stokRendah['jumlah']; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Tambah Logistik</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="aksi" value="tambah">

                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                <option>Pangan</option>
                                <option>Sandang</option>
                                <option>Kesehatan</option>
                                <option>Peralatan</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jumlah</label>
                                <input type="number" name="jumlah" class="form-control" min="0" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Satuan</label>
                                <input type="text" name="satuan" class="form-control" placeholder="kg/dus/pcs" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lokasi Simpan</label>
                            <input type="text" name="lokasi" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Batas Minimum</label>
                            <input type="number" name="batas_minimum" class="form-control" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3"></textarea>
                        </div>

                        <button class="btn btn-primary w-100">Simpan Logistik</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text" name="keyword" class="form-control" placeholder="Cari barang atau lokasi..." value="<?= htmlspecialchars($keyword); ?>">
                </div>
                <div class="col-md-5">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        <?php while($option = mysqli_fetch_assoc($kategoriOptions)){ ?>
                        <option value="<?= htmlspecialchars($option['kategori']); ?>" <?= $kategori==$option['kategori'] ? "selected" : ""; ?>>
                            <?= htmlspecialchars($option['kategori']); ?>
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
                            <th>Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while($item = mysqli_fetch_assoc($data)){ 
                        $rendah = $item['jumlah'] <= $item['batas_minimum'];
                    ?>
                        <tr>
                            <td>
                                <b><?= htmlspecialchars($item['nama']); ?></b>
                                <div class="small text-muted"><?= htmlspecialchars($item['keterangan']); ?></div>
                            </td>
                            <td><?= htmlspecialchars($item['kategori']); ?></td>
                            <td><?= $item['jumlah']; ?> <?= htmlspecialchars($item['satuan']); ?></td>
                            <td><?= htmlspecialchars($item['lokasi']); ?></td>
                            <td>
                                <?php if($rendah){ ?>
                                <span class="badge bg-danger">Stok Rendah</span>
                                <?php }else{ ?>
                                <span class="badge bg-success">Aman</span>
                                <?php } ?>
                            </td>
                            <td>
                                <form method="POST" class="row g-1">
                                    <input type="hidden" name="aksi" value="update_stok">
                                    <input type="hidden" name="id" value="<?= $item['id']; ?>">
                                    <div class="col-4">
                                        <input type="number" name="jumlah" class="form-control form-control-sm" value="<?= $item['jumlah']; ?>" min="0">
                                    </div>
                                    <div class="col-4">
                                        <input type="text" name="lokasi" class="form-control form-control-sm" value="<?= htmlspecialchars($item['lokasi']); ?>">
                                    </div>
                                    <div class="col-4">
                                        <input type="text" name="keterangan" class="form-control form-control-sm" value="<?= htmlspecialchars($item['keterangan']); ?>">
                                    </div>
                                    <div class="col-12 d-grid">
                                        <button class="btn btn-success btn-sm">Update</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>

                    <?php if(mysqli_num_rows($data) == 0){ ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada data logistik.</td>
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
