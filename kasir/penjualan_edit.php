<?php 
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'];

?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Edit</h4>
        </div>
        <div class="panel-body">

            <form action="penjualan_update.php" method="post">

                <input type="hidden" name="id" value="<?= $d['id_jual']; ?>">

                <div class="form-group">
                    <label>Kendaraan</label>
                    <select name="kendaraan_nomor" class="form-control" required>
                        <option value="<?= $d['kendaraan_nomor']; ?>" selected>
                            <?= $d['kendaraan_nomor']." - ".$d['kendaraan_nama']." (".$d['kendaraan_tipe'].")"; ?>
                        </option>
                        <?php 
                        $kendaraan = mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE kendaraan_nomor != '".$d['kendaraan_nomor']."'");
                        while($k = mysqli_fetch_assoc($kendaraan)){
                        ?>
                        <option value="<?= $k['kendaraan_nomor']; ?>">
                            <?= $k['kendaraan_nomor']." - ".$k['kendaraan_nama']." (".$k['kendaraan_tipe'].")"; ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>User</label>
                    <select name="user_id" class="form-control" required>
                        <option value="<?= $d['user_id']; ?>" selected>
                            <?= $d['pelanggan_nama']; ?>
                        </option>
                        <?php 
                        $users = mysqli_query($koneksi, "SELECT * FROM user WHERE user_id != '".$d['user_id']."'");
                        while($u = mysqli_fetch_assoc($users)){
                        ?>
                        <option value="<?= $u['user_id']; ?>"><?= $u['user_nama']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" required class="form-control" 
                    value="<?= $d['pinjam_tgl_pinjam']; ?>">
                </div>

                <div class="form-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" required class="form-control" 
                    value="<?= $d['pinjam_tgl_kembali']; ?>">
                </div>

                <div class="form-group">
                    <label>Status Peminjaman</label>
                    <select name="pinjam_status" class="form-control" required>
                        <option value="1" <?= ($d['pinjam_status']=='1') ? 'selected' : ''; ?>>Pinjam</option>
                        <option value="2" <?= ($d['pinjam_status']=='2') ? 'selected' : ''; ?>>Kembali</option>
                    </select>
                </div>

                <input type="submit" value="UPDATE" class="btn btn-primary">

            </form>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>