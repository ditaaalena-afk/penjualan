<?php 
include '../koneksi.php';

if (
    isset($_POST['username']) && 
    isset($_POST['password']) && 
    isset($_POST['user_nama']) &&
    isset($_POST['user_status'])
) {

    $username = $_POST['username'];
    $password = $_POST['password']; 
    $nama     = $_POST['user_nama'];
    $status   = $_POST['user_status'];

    $query = "INSERT INTO user (username, password, user_nama, user_status) 
              VALUES ('$username', '$password', '$nama', '$status')";

    $hasil = mysqli_query($koneksi, $query);

    if(!$hasil){
        die("Query Gagal: ".mysqli_error($koneksi));
    }

    header("location:user.php");
    exit();

} else {
    die("Form tidak lengkap!");
}
?>
