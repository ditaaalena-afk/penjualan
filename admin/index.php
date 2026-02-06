<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <div class="alert alert-info text-center">
        <h4 style="margin-bottom: 0px;"><b>Selamat Datang!</b>di Sistem Informasi Penjualan</h4>
</div>

<div class="panel">
    <div class="panel-heading">
        <h4>Dashboard</h4>
</div>

<div class="panel-body">
    <div class="row">

        <div class="col-md-4">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h1>
                        <i class="glyphicon glyphicon-user"></i>
                        <span class="pull-right">
                            <?php
                            $pelanggan = mysqli_query($koneksi,"select * from user");
                            echo mysqli_num_rows($pelanggan);
                            ?>
                        </span>
                    </h1>
                    Jumlah Pelanggan
                </div>
            </div>
        </div>

           <div class="col-md-4">
            <div class="panel panel-warning">
                <div class="panel-heading">
                    <h1>
                        <i class="glyphicon glyphicon-retweet"></i>
                        <span class="pull-right">
                            <?php
                            $proses = mysqli_query($koneksi,"select * from barang");
                            echo mysqli_num_rows($proses);
                            ?>
                        </span>
                    </h1>
                    Jumlah Barang
                </div>
            </div>
        </div>

          

         <div class="col-md-4">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <h1>
                        <i class="glyphicon glyphicon-ok-circle"></i>
                        <span class="pull-right">
                            <?php
                            $proses = mysqli_query($koneksi,"select * from penjualan");
                            echo mysqli_num_rows($proses);
                            ?>
                        </span>
                    </h1>
                    Penjualan
                    </div>
                </div>
            </div>
        </div>
     </div>
</div>

<div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr>
                    <th width="1%">No</th>
                    <th>ID Jual</th>
                    <th>Tanggal</th>
                    <th>ID User</th>
                    <th>Total</th>
                </tr>

                <?php
                $data = mysqli_query($koneksi,"
                      SELECT p.*, u.user_nama
                      FROM penjualan p
                      LEFT JOIN user u ON p.user_id = u.user_id
                      ORDER BY p.id_jual DESC
                      LIMIT 10
                    ");

                $no=1;
                while($d=mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['id_jual'] ?></td>
                    <td><?= $d['tgl_jual'] ?></td>
                    <td><?= $d['user_id'] ?? '-' ?></td>
                    <td>Rp <?= number_format($d['total_harga']) ?></td>
                    
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</div>

<?php
include 'footer.php'
?>