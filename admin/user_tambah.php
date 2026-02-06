<?php include 'header.php'; ?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Tambah User</h4>
        </div>
        <div class="panel-body">

            <form action="user_aksi.php" method="post">

    <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="user_nama" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Status</label>
        <select name="user_status" class="form-control" required>
            <option value="1">Admin</option>
            <option value="2">Kasir</option>
        </select>
    </div>

    <input type="submit" class="btn btn-primary" value="Simpan">

</form>

        </div>
    </div>
</div>
