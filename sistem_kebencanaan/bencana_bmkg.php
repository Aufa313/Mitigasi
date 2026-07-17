<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

include "includes/bmkg.php";

$latest = bmkgLatestEarthquake();
$recent = bmkgRecentEarthquakes();
$latestLat = null;
$latestLng = null;

if($latest && isset($latest['Coordinates'])){
    [$latestLat, $latestLng] = bmkgCoordinates($latest['Coordinates']);
}

$backUrl = "dashboard.php";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bencana Terkini BMKG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        #map {
            height: 360px;
            border-radius: 8px;
        }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Bencana Terkini BMKG</span>
        <div>
            <a href="posko.php" class="btn btn-light btn-sm">Lihat Posko</a>
            <a href="<?= $backUrl; ?>" class="btn btn-secondary btn-sm">Dashboard</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <?php if(!$latest){ ?>
    <div class="alert alert-warning">
        Data BMKG belum bisa dimuat. Periksa koneksi internet server atau coba lagi beberapa saat.
    </div>
    <?php } else { ?>
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-danger text-white">
                    Gempa Terbaru
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted">Magnitude</div>
                            <h1 class="display-5 mb-0"><?= htmlspecialchars($latest['Magnitude']); ?></h1>
                        </div>
                        <span class="badge bg-dark"><?= htmlspecialchars($latest['Tanggal']); ?>, <?= htmlspecialchars($latest['Jam']); ?></span>
                    </div>

                    <hr>

                    <p class="mb-2"><b>Wilayah:</b> <?= htmlspecialchars($latest['Wilayah']); ?></p>
                    <p class="mb-2"><b>Kedalaman:</b> <?= htmlspecialchars($latest['Kedalaman']); ?></p>
                    <p class="mb-2"><b>Koordinat:</b> <?= htmlspecialchars($latest['Lintang']); ?>, <?= htmlspecialchars($latest['Bujur']); ?></p>
                    <p class="mb-0"><b>Potensi:</b> <?= htmlspecialchars($latest['Potensi']); ?></p>

                    <?php if(isset($latest['Dirasakan']) && $latest['Dirasakan'] != ''){ ?>
                    <p class="mt-2 mb-0"><b>Dirasakan:</b> <?= htmlspecialchars($latest['Dirasakan']); ?></p>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div id="map"></div>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-dark text-white">
            Daftar Gempa Signifikan Terbaru
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Waktu</th>
                            <th>Magnitude</th>
                            <th>Kedalaman</th>
                            <th>Wilayah</th>
                            <th>Potensi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    foreach($recent as $row){
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['Tanggal']); ?>, <?= htmlspecialchars($row['Jam']); ?></td>
                            <td><span class="badge bg-danger"><?= htmlspecialchars($row['Magnitude']); ?></span></td>
                            <td><?= htmlspecialchars($row['Kedalaman']); ?></td>
                            <td><?= htmlspecialchars($row['Wilayah']); ?></td>
                            <td><?= htmlspecialchars($row['Potensi']); ?></td>
                        </tr>
                    <?php } ?>

                    <?php if(count($recent) == 0){ ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Data gempa signifikan belum tersedia.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="small text-muted">
                Sumber data: BMKG Data Terbuka.
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const latestLat = <?= $latestLat === null ? 'null' : json_encode($latestLat); ?>;
const latestLng = <?= $latestLng === null ? 'null' : json_encode($latestLng); ?>;
const latestTitle = <?= json_encode($latest ? $latest['Wilayah'] : 'Gempa terbaru'); ?>;

if (latestLat !== null && latestLng !== null && document.getElementById('map')) {
    const map = L.map('map').setView([latestLat, latestLng], 6);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    L.marker([latestLat, latestLng])
        .addTo(map)
        .bindPopup(latestTitle)
        .openPopup();
}
</script>

</body>
</html>
