<?php 
include 'header.php';
include '../koneksi.php';

$nomor = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$nomor'");
$d = mysqli_fetch_assoc($data);
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Edit Barang</h4>
        </div>
        <div class="panel-body">

            <form action="barang_update.php" method="post">

                <div class="form-group">
                    <label>Id Barang</label>
                    <input type="text" name="id_barang" class="form-control" 
                           value="<?= $d['id_barang']; ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="barang_nama" class="form-control" 
                           value="<?= $d['barang_nama']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" 
                           value="<?= $d['harga_beli']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Harga Jual</label>
                    <input type="number" name="harga_jual" class="form-control" 
                           value="<?= $d['harga_jual']; ?>" required>
                </div>

                <br>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="barang.php" class="btn btn-danger">Kembali</a>

            </form>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
