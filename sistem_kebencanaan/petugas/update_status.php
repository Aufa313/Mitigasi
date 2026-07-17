<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != "petugas") {
    header("Location: ../login.php?pesan=aksesditolak");
    exit();
}

include "../koneksi.php";

$id = mysqli_real_escape_string($koneksi, $_POST['id']);
$status_darurat = mysqli_real_escape_string($koneksi, $_POST['status_darurat']);
$status_penanganan = mysqli_real_escape_string($koneksi, $_POST['status_penanganan']);

$query = mysqli_query(
    $koneksi,
    "UPDATE laporan_bencana
    SET
        status_darurat='$status_darurat',
        status_penanganan='$status_penanganan'
    WHERE id='$id'"
);

if ($query) {
    header("Location: laporan.php?pesan=berhasil");
    exit();
}

echo "Status gagal diperbarui.";
?>
