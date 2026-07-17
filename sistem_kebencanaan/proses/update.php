<?php

include '../koneksi.php';

$id = mysqli_real_escape_string($koneksi, $_POST['id']);
$status_darurat = mysqli_real_escape_string($koneksi, $_POST['status_darurat']);
$status_penanganan = mysqli_real_escape_string($koneksi, $_POST['status_penanganan']);

$query = mysqli_query($koneksi,
    "UPDATE laporan_bencana
     SET
        status_darurat = '$status_darurat',
        status_penanganan = '$status_penanganan'
     WHERE id = '$id'"
);

if($query){
    header("Location: ../admin/dashboard.php?pesan=Data berhasil diperbarui");
    exit();
}else{
    echo mysqli_error($koneksi);
}

?>