<?php
// transaksi_hapus.php
include '../koneksi.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_ jual= $id");
}
header('location: penjualan.php');
exit;