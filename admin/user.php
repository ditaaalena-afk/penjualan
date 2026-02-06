<?php 
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Data User</h4>
        </div>

        <div class="panel-body">

            <a href="user_tambah.php" class="btn btn-sm btn-primary">Tambah User</a>
            <br><br>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="1%">No</th>
                        <th>ID User</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Nama</th>
                        <th>Status</th>
                        <th width="15%">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $user = mysqli_query($koneksi, "SELECT * FROM user ORDER BY user_id ASC");
                    while ($u = mysqli_fetch_assoc($user)) {

                        // STATUS USER
                        if ($u['user_status'] == 1) {
                            $status = "<span class='badge bg-success'>Admin</span>";
                        } elseif ($u['user_status'] == 2) {
                            $status = "<span class='badge bg-info'>Kasir</span>";
                        } else {
                            $status = "<span class='badge bg-secondary'>Unknown</span>";
                        }
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $u['user_id']; ?></td>
                            <td><?= $u['username']; ?></td>
                            <td><?= $u['password']; ?></td> 
                            <td><?= $u['user_nama']; ?></td>
                            <td><?= $status; ?></td>
                            <td>
                                <a class="btn btn-sm btn-warning" 
                                   href="user_edit.php?id=<?= $u['user_id']; ?>">Edit</a>

                                <a class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Yakin ingin menghapus user ini?')"
                                   href="user_hapus.php?id=<?= $u['user_id']; ?>">Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
 