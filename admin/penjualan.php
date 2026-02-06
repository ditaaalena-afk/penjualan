<?php include 'header.php'; ?>
<?php include '../koneksi.php'; ?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Data Penjualan</h4>
        </div>

        <div class="panel-body">
            <a href="penjualan_tambah.php" class="btn btn-info btn-sm">Tambah Penjualan</a>
            <br><br>

            <table class="table table-bordered table-striped">
                <tr>
                    <th>No</th>
                    <th>ID Jual</th>
                    <th>ID Barang</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "SELECT * FROM penjualan ORDER BY id_jual DESC");
                while($d = mysqli_fetch_assoc($data)){
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['id_jual']; ?></td>
                    <td><?= $d['id_barang']; ?></td>
                    <td><?= $d['jumlah']; ?></td>
                    <td>Rp <?= number_format($d['harga_barang']); ?></td>
                    <td><b>Rp <?= number_format($d['total_harga']); ?></b></td>
                    <td><?= $d['tgl_jual']; ?></td>
                    <td><?= $d['user_id']; ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
