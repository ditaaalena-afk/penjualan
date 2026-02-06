<?php
include '../koneksi.php';

$nomor = $_POST['id_barang'];
$nama = $_POST['barang_nama'];
$harga_beli = $_POST['harga_beli'];
$harga_jual = $_POST['harga_jual'];
$stok = $_POST['stok'];

mysqli_query($koneksi, "UPDATE barang SET 
    barang_nama='$nama',
    harga_beli='$harga_beli',
    harga_jual='$harga_jual',
    stok='$stok',
    WHERE id_barang='$nomor'
");

header("location: barang.php");
?>
