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
    $nama = dbValue($koneksi, trim($_POST['nama']));
    $wilayah = dbValue($koneksi, trim($_POST['wilayah']));
    $alamat = dbValue($koneksi, trim($_POST['alamat']));
    $lat = (float) $_POST['lat'];
    $lng = (float) $_POST['lng'];
    $kapasitas = (int) $_POST['kapasitas'];
    $terisi = (int) $_POST['terisi'];
    $kontak = dbValue($koneksi, trim($_POST['kontak']));
    $penanggungJawab = dbValue($koneksi, trim($_POST['penanggung_jawab']));
    $fasilitas = dbValue($koneksi, trim($_POST['fasilitas']));
    $status = dbValue($koneksi, trim($_POST['status']));

    if($aksi == 'tambah'){
        mysqli_query(
            $koneksi,
            "INSERT INTO posko_bencana
            (nama, wilayah, alamat, lat, lng, kapasitas, terisi, kontak, penanggung_jawab, fasilitas, status)
            VALUES
            ('$nama', '$wilayah', '$alamat', $lat, $lng, $kapasitas, $terisi, '$kontak', '$penanggungJawab', '$fasilitas', '$status')"
        );
    }

    if($aksi == 'update'){
        $id = (int) $_POST['id'];

        mysqli_query(
            $koneksi,
            "UPDATE posko_bencana
             SET nama='$nama',
                 wilayah='$wilayah',
                 alamat='$alamat',
                 lat=$lat,
                 lng=$lng,
                 kapasitas=$kapasitas,
                 terisi=$terisi,
                 kontak='$kontak',
                 penanggung_jawab='$penanggungJawab',
                 fasilitas='$fasilitas',
                 status='$status'
             WHERE id=$id"
        );
    }

    header("Location: posko.php?pesan=berhasil");
    exit();
}

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($koneksi, trim($_GET['keyword'])) : '';
$whereSql = $keyword != '' ? "WHERE nama LIKE '%$keyword%' OR wilayah LIKE '%$keyword%' OR alamat LIKE '%$keyword%'" : '';
$data = mysqli_query($koneksi, "SELECT * FROM posko_bencana $whereSql ORDER BY wilayah ASC, nama ASC");
$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM posko_bencana"));
$aktif = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM posko_bencana WHERE status='Aktif'"));
$hampirPenuh = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM posko_bencana WHERE status='Hampir Penuh' OR terisi >= kapasitas * 0.9"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Posko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Kelola Posko</span>
        <div>
            <a href="../posko.php" class="btn btn-light btn-sm">Lihat Posko</a>
            <a href="dashboard.php" class="btn btn-secondary btn-sm">Dashboard</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <?php if(isset($_GET['pesan'])){ ?>
    <div class="alert alert-success alert-dismissible fade show">
        Data posko berhasil diperbarui.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php } ?>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Total Posko</div>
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
                    <div class="text-muted">Hampir Penuh</div>
                    <h2><?= $hampirPenuh['jumlah']; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">Tambah Posko</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="aksi" value="tambah">
                        <?php include "posko_form_fields.php"; ?>
                        <button class="btn btn-success w-100">Simpan Posko</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-10">
                    <input type="text" name="keyword" class="form-control" placeholder="Cari posko, wilayah, atau alamat..." value="<?= htmlspecialchars($keyword); ?>">
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary">Cari</button>
                </div>
            </form>

            <?php while($posko = mysqli_fetch_assoc($data)){ ?>
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <form method="POST" class="row g-2">
                        <input type="hidden" name="aksi" value="update">
                        <input type="hidden" name="id" value="<?= $posko['id']; ?>">

                        <div class="col-md-6">
                            <label class="form-label">Nama Posko</label>
                            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($posko['nama']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Wilayah</label>
                            <input type="text" name="wilayah" class="form-control" value="<?= htmlspecialchars($posko['wilayah']); ?>" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2" required><?= htmlspecialchars($posko['alamat']); ?></textarea>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Latitude</label>
                            <input type="text" name="lat" class="form-control" value="<?= htmlspecialchars($posko['lat']); ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Longitude</label>
                            <input type="text" name="lng" class="form-control" value="<?= htmlspecialchars($posko['lng']); ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Kapasitas</label>
                            <input type="number" name="kapasitas" class="form-control" value="<?= $posko['kapasitas']; ?>" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Terisi</label>
                            <input type="number" name="terisi" class="form-control" value="<?= $posko['terisi']; ?>" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kontak</label>
                            <input type="text" name="kontak" class="form-control" value="<?= htmlspecialchars($posko['kontak']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Penanggung Jawab</label>
                            <input type="text" name="penanggung_jawab" class="form-control" value="<?= htmlspecialchars($posko['penanggung_jawab']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option <?= $posko['status']=='Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option <?= $posko['status']=='Hampir Penuh' ? 'selected' : ''; ?>>Hampir Penuh</option>
                                <option <?= $posko['status']=='Penuh' ? 'selected' : ''; ?>>Penuh</option>
                                <option <?= $posko['status']=='Tidak Aktif' ? 'selected' : ''; ?>>Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Fasilitas</label>
                            <input type="text" name="fasilitas" class="form-control" value="<?= htmlspecialchars($posko['fasilitas']); ?>" required>
                        </div>
                        <div class="col-md-12 d-grid">
                            <button class="btn btn-primary">Update Posko</button>
                        </div>
                    </form>
                </div>
            </div>
            <?php } ?>

            <?php if(mysqli_num_rows($data) == 0){ ?>
            <div class="alert alert-warning">Tidak ada data posko.</div>
            <?php } ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
