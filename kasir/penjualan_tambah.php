<?php 
include '../koneksi.php';
include 'header.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start(); 
}
?>

<h3>Tambah Penjualan</h3>

<form action="penjualan_aksi.php" method="post">

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Barang</th>
            <th>Harga Jual</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $barang = mysqli_query($koneksi,"SELECT * FROM barang");
    while($b = mysqli_fetch_assoc($barang)){
    ?>
        <tr>
            <td><?= $b['barang_nama']; ?></td>
            <td>Rp <?= number_format($b['harga_jual']); ?></td>
            <td width="100">
                <input type="number"
                       name="jumlah[<?= $b['id_barang']; ?>]"
                       value="0"
                       min="0"
                       class="form-control jumlah"
                       data-harga="<?= $b['harga_jual']; ?>"
                       data-id="<?= $b['id_barang']; ?>">
            </td>
            <td>
                <input type="text"
                       name="total[<?= $b['id_barang']; ?>]"
                       class="form-control total_harga"
                       data-id="<?= $b['id_barang']; ?>"
                       value="0"
                       readonly>
            </td>
            <!-- input hidden untuk harga per barang -->
            <input type="hidden" name="harga[<?= $b['id_barang']; ?>]" value="<?= $b['harga_jual']; ?>">
        </tr>
    <?php } ?>
    </tbody>
</table>

<div class="form-group mt-3">
    <label>Tanggal Jual</label>
    <input type="date" name="tgl_jual" class="form-control" required>
</div>

<!-- User ID kasir -->
<input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?? 1; ?>">

<button type="submit" class="btn btn-primary mt-3">
    Simpan
</button>

</form>

<script>
// JavaScript untuk menghitung total harga otomatis
document.querySelectorAll('.jumlah').forEach(function(input){
    input.addEventListener('input', function(){
        let harga = parseInt(this.dataset.harga);
        let qty = parseInt(this.value);
        if(isNaN(qty)) qty = 0;
        let total = harga * qty;

        let id = this.dataset.id;
        document.querySelector('.total_harga[data-id="'+id+'"]').value = total;
    });
});
</script>

<?php include 'footer.php'; ?>
