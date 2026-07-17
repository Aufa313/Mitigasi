<?php
session_start();

include '../koneksi.php';

// Hapus session lama (jika ada)
session_unset();
session_destroy();

session_start();

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM user
    WHERE username='$username'
    AND password='$password'"
);

if(mysqli_num_rows($query) == 1){

    $user = mysqli_fetch_assoc($query);

    $_SESSION['id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    header("Location: ../dashboard.php");
exit();


}else{

    echo "
    <script>
        alert('Username atau Password Salah!');
        window.location='../login.php';
    </script>
    ";

    exit();

}
?>