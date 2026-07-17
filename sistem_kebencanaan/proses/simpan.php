<?php

session_start();

include '../koneksi.php';

$user_id = isset($_SESSION['id']) ? mysqli_real_escape_string($koneksi, $_SESSION['id']) : '';
$nama = mysqli_real_escape_string($koneksi, $_POST['nama_pelapor'] ?? '');
$jenis = mysqli_real_escape_string($koneksi, $_POST['jenis_bencana'] ?? '');
$lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi_wilayah'] ?? '');
$deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi'] ?? '');
$status = mysqli_real_escape_string($koneksi, $_POST['status_darurat'] ?? '');

$fotoPath = null;
$uploadDir = dirname(__DIR__) . '/uploads/laporan';

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

    if (in_array($ext, $allowedExt, true)) {
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES['foto']['name']));
        $targetFile = $uploadDir . '/' . $fileName;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetFile)) {
            $fotoPath = 'uploads/laporan/' . $fileName;
        }
    }
}

$fotoValue = $fotoPath ? "'$fotoPath'" : 'NULL';

$query = mysqli_query(
    $koneksi,
    "INSERT INTO laporan_bencana
    (
        user_id,
        nama_pelapor,
        jenis_bencana,
        lokasi_wilayah,
        deskripsi,
        status_darurat,
        foto
    )
    VALUES
    (
        '$user_id',
        '$nama',
        '$jenis',
        '$lokasi',
        '$deskripsi',
        '$status',
        $fotoValue
    )"
);

if($query){

    if(isset($_SESSION['role'])){

        if($_SESSION['role'] == "warga"){

            header("Location: ../warga/dashboard.php?pesan=sukses");

        }elseif($_SESSION['role'] == "admin"){

            header("Location: ../admin/dashboard.php?pesan=sukses");

        }elseif($_SESSION['role'] == "petugas"){

            header("Location: ../petugas/dashboard.php?pesan=sukses");

        }

    }else{

        header("Location: ../login.php");

    }

}else{

    echo "Data gagal disimpan.";

}
?>