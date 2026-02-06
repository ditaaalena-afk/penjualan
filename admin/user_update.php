<?php
include '../koneksi.php';


$user_id     = $_POST['user_id'];
$username     = $_POST['username'];
$password_baru = $_POST['password']; 
$nama         = $_POST['user_nama'];
$status       = $_POST['user_status'];

if($password_baru == "" || empty($password_baru)){
 
    mysqli_query($koneksi, "
        UPDATE user SET 
            username='$username',
            user_nama='$nama',
            user_status='$status'
        WHERE user_id='$user_id'
    ");
} else {
    
    mysqli_query($koneksi, "
        UPDATE user SET 
            username='$username',
            password='$password_baru',
            user_nama='$nama',
            user_status='$status'
        WHERE user_id='$user_id'
    ");
}

// Kembali ke halaman user.php
header("location:user.php");
?>
