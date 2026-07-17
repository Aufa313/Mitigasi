<?php

// Konfigurasi koneksi database untuk InfinityFree
$host = "sql303.byetcluster.com";
$user = "if0_42362414";
$password = "Fathur354"; 
$database = "if0_42362414_mitigasi_bencana";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");

?>