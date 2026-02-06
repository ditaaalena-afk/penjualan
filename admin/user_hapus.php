<?php 
include '../koneksi.php';

$user_id = $_GET['user_id'];
mysqli_query($koneksi, "DELETE FROM user WHERE user_id='$user_id'");
header("location:user.php");
?>
