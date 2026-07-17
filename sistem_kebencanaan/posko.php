<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

include "koneksi.php";
include "includes/database_setup.php";

ensureOperationalTables($koneksi);

$wilayah = isset($_GET['wilayah']) ? mysqli_real_escape_string($koneksi, $_GET['wilayah']) : '';
$status = isset($_GET['status']) ? mysqli_real_escape_string($koneksi, $_GET['status']) : '';
$where = [];

if($wilayah != ''){
    $where[] = "wilayah='$wilayah'";
}

if($status != ''){
    $where[] = "status='$status'";
}

$whereSql = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';
$data = mysqli_query($koneksi, "SELECT * FROM posko_bencana $whereSql ORDER BY wilayah ASC, nama ASC");
$filteredPosko = [];

while($row = mysqli_fetch_assoc($data)){
    $row['lat'] = (float) $row['lat'];
    $row['lng'] = (float) $row['lng'];
    $row['kapasitas'] = (int) $row['kapasitas'];
    $row['terisi'] = (int) $row['terisi'];
    $filteredPosko[] = $row;
}

$wilayahOptions = mysqli_query($koneksi, "SELECT DISTINCT wilayah FROM posko_bencana ORDER BY wilayah ASC");
$statusOptions = mysqli_query($koneksi, "SELECT DISTINCT status FROM posko_bencana ORDER BY status ASC");

$totalKapasitas = 0;
$totalTerisi = 0;

foreach($filteredPosko as $posko){
    $totalKapasitas += $posko['kapasitas'];
    $totalTerisi += $posko['terisi'];
}

$tersedia = $totalKapasitas - $totalTerisi;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Posko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        #map { height: 420px; border-radius: 8px; }
        .progress { height: 8px; }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <span class="navbar-brand">Informasi Posko Bencana</span>
        <div>
            <a href="bencana_bmkg.php" class="btn btn-light btn-sm">Data BMKG</a>
            <a href="dashboard.php" class="btn btn-secondary btn-sm">Dashboard</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Jumlah Posko</div>
                    <h2><?= count($filteredPosko); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Total Kapasitas</div>
                    <h2><?= $totalKapasitas; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Sisa Kapasitas</div>
                    <h2><?= $tersedia; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-5">
            <select name="wilayah" class="form-select">
                <option value="">Semua Wilayah</option>
                <?php while($option = mysqli_fetch_assoc($wilayahOptions)){ ?>
                <option value="<?= htmlspecialchars($option['wilayah']); ?>" <?= $wilayah==$option['wilayah'] ? "selected" : ""; ?>>
                    <?= htmlspecialchars($option['wilayah']); ?>
                </option>
                <?php } ?>
            </select>
        </div>
        <div class="col-md-5">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <?php while($option = mysqli_fetch_assoc($statusOptions)){ ?>
                <option value="<?= htmlspecialchars($option['status']); ?>" <?= $status==$option['status'] ? "selected" : ""; ?>>
                    <?= htmlspecialchars($option['status']); ?>
                </option>
                <?php } ?>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-success" type="submit">Filter</button>
        </div>
    </form>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div id="map"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <?php foreach($filteredPosko as $index => $posko){ 
                $persen = $posko['kapasitas'] > 0 ? round(($posko['terisi'] / $posko['kapasitas']) * 100) : 0;
                $barClass = $persen >= 90 ? 'bg-danger' : ($persen >= 70 ? 'bg-warning' : 'bg-success');
            ?>
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between gap-3">
                        <h5 class="mb-1"><?= htmlspecialchars($posko['nama']); ?></h5>
                        <span class="badge <?= $posko['status']=="Hampir Penuh" ? "bg-warning text-dark" : "bg-success"; ?>">
                            <?= htmlspecialchars($posko['status']); ?>
                        </span>
                    </div>

                    <div class="text-muted mb-2"><?= htmlspecialchars($posko['wilayah']); ?></div>
                    <p class="mb-2"><?= htmlspecialchars($posko['alamat']); ?></p>

                    <div class="mb-2">
                        <div class="d-flex justify-content-between small">
                            <span>Kapasitas: <?= $posko['terisi']; ?>/<?= $posko['kapasitas']; ?></span>
                            <span><?= $persen; ?>%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar <?= $barClass; ?>" style="width: <?= $persen; ?>%"></div>
                        </div>
                    </div>

                    <p class="mb-1"><b>Kontak:</b> <?= htmlspecialchars($posko['kontak']); ?></p>
                    <p class="mb-2"><b>Penanggung jawab:</b> <?= htmlspecialchars($posko['penanggung_jawab']); ?></p>
                    <div class="small"><b>Fasilitas:</b> <?= htmlspecialchars($posko['fasilitas']); ?></div>

                    <button type="button" class="btn btn-outline-success btn-sm mt-3" onclick="focusPosko(<?= $index; ?>)">
                        Lihat di Peta
                    </button>
                </div>
            </div>
            <?php } ?>

            <?php if(count($filteredPosko) == 0){ ?>
            <div class="alert alert-warning">Tidak ada posko yang sesuai filter.</div>
            <?php } ?>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const poskoData = <?= json_encode($filteredPosko); ?>;
const map = L.map('map').setView([-6.2, 106.82], 11);
const markers = [];

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 18,
    attribution: '&copy; OpenStreetMap'
}).addTo(map);

poskoData.forEach((posko, index) => {
    const marker = L.marker([posko.lat, posko.lng]).addTo(map);
    const sisa = posko.kapasitas - posko.terisi;
    marker.bindPopup(`
        <b>${posko.nama}</b><br>
        ${posko.alamat}<br>
        Kapasitas: ${posko.terisi}/${posko.kapasitas}<br>
        Sisa: ${sisa}<br>
        Kontak: ${posko.kontak}
    `);
    markers[index] = marker;
});

if (markers.length > 0) {
    const group = L.featureGroup(markers);
    map.fitBounds(group.getBounds().pad(0.2));
}

function focusPosko(index) {
    const posko = poskoData[index];
    const marker = markers[index];

    if (!posko || !marker) {
        return;
    }

    map.setView([posko.lat, posko.lng], 15);
    marker.openPopup();
}
</script>

</body>
</html>
