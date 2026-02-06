<?php
include '../koneksi.php';

$nomor = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang='$nomor'");

header("location: barang.php");
?>
