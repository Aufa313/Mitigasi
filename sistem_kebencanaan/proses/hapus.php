<?php

include '../koneksi.php';

$id = $_GET['id'];

$query = mysqli_query(
    $koneksi,
    "DELETE FROM laporan_bencana WHERE id='$id'"
);

if($query){

    header("Location: ../dashboard.php?pesan=Data berhasil dihapus");

}else{

    header("Location: ../dashboard.php?pesan=Data gagal dihapus");

}

exit();

?>