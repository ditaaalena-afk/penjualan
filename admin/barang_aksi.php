<?php
include '../koneksi.php';

$nomor = $_POST['id_barang'];
$nama = $_POST['barang_nama'];
$harga_beli = $_POST['harga_beli'];
$harga_jual = $_POST['harga_jual'];
$stok = $_POST['stok'];

mysqli_query($koneksi, "INSERT INTO barang VALUES(
    '$nomor',
    '$nama',
    '$harga_beli',
    '$harga_jual',
    '$stok'
)");

header("location: barang.php");
?>
