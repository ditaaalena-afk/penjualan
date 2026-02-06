<?php 
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Data Barang</h4>
        </div>
        <div class="panel-body">

            <a href="barang_tambah.php" class="btn btn-sm btn-primary">
                Tambah Barang
            </a>

            <br><br>

            <table class="table table-bordered table-striped">
                <head>
                    <tr>
                        <th width="1%">No</th>
                        <th>Nama Barang</th>
                        <th>Harga Beli</th>
                        <th>Harga jual</th>
                        <th>Stok</th>
                        <th width="15%">Opsi</th>
                    </tr>
                </head>
                <body>
                    <?php
                    $no = 1;

                    $data = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id_barang ASC");

                    while ($k = mysqli_fetch_assoc($data)) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $k['barang_nama']; ?></td>
                            <td>Rp <?= number_format($k['harga_beli']); ?></td>
                            <td>Rp <?= number_format($k['harga_jual']); ?></td>
                            <td><?= $k['stok']; ?></td>
                            <td>
                                <a href="barang_edit.php?id" 
                                   class="btn btn-sm btn-warning">
                                   Edit
                                </a>

                                <a onclick="return confirm('Yakin menghapus data ini?')" 
                                   href="barang_hapus.php?id"
                                   class="btn btn-sm btn-danger">
                                   Hapus
                                </a>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </body>
            </table>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
