<?php 
include 'header.php';
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Query ambil data user
$data = mysqli_query($koneksi, "SELECT * FROM user WHERE user_id='$id'");
$u = mysqli_fetch_assoc($data);
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Edit User</h4>
        </div>

        <div class="panel-body">

            <form action="user_update.php" method="post">

                <div class="form-group">
                    <label>ID User</label>
                    <input type="text" name="user_id" class="form-control" value="<?= $u['user_id']; ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" value="<?= $u['username']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Password (isi baru untuk mengganti)</label>
                    <input type="text" name="password" class="form-control" placeholder="Biarkan kosong jika tidak diganti">
                    <small class="text-muted">Password sekarang: <?= $u['password']; ?></small>
                </div>

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="user_nama" class="form-control" value="<?= $u['user_nama']; ?>" required>
                </div>


                <div class="form-group">
                    <label>Status</label>
                    <select name="user_status" class="form-control" required>
                        <option value="1" <?= $u['user_status']==1?'selected':'' ?>>Admin</option>
                        <option value="2" <?= $u['user_status']==2?'selected':'' ?>>Kasir</option>
                    </select>
                </div>

                <br>

                <input type="submit" class="btn btn-primary" value="Update">
                <a href="user.php" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
