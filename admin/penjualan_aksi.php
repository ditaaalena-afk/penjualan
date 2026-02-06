<?php
include '../koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jumlah = $_POST['jumlah']; // array jumlah per barang
    $harga = $_POST['harga'];   // array harga per barang
    $tgl_jual = $_POST['tgl_jual'];
    $user_id = $_POST['user_id'];

    foreach ($jumlah as $id_barang => $qty) {
        if ($qty > 0) { // hanya simpan barang yang dibeli
            $harga_barang = $harga[$id_barang];
            $total_harga = $qty * $harga_barang;

            // Insert ke tabel penjualan
            $query = "INSERT INTO penjualan 
                      (id_barang, jumlah, harga_barang, total_harga, tgl_jual, user_id)
                      VALUES 
                      ('$id_barang', '$qty', '$harga_barang', '$total_harga', '$tgl_jual', '$user_id')";

            mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));
        }
    }

    // Redirect ke halaman penjualan
    header("Location: penjualan.php");
    exit;
}
?>
