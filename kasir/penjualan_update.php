<?php 
include '../koneksi.php';

$id_jual = $_POST['id_jual'];
$id_barang = $_POST['id_barang'];
$barang_nama = $_POST['barang_nama'];
$harga_jual = $_POST['harga_jual'];
$tgl_jual = $_POST['tgl_jual'];

$update = mysqli_query($koneksi, "
    UPDATE penjualan SET 
        id_jual = '$id_jual
        barang_nama = '$barang_nama',
        harga_jual = '$harga_jual',
        tgl_jual = '$tgl_jual'
    WHERE $penjualan = 'penjualan'
");

if(!$update){
    die("Query Gagal: ".mysqli_error($koneksi));
}

header("location: penjualan.php");
exit();
?>