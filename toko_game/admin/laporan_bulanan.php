<?php
include '../config/koneksi.php';

// Ambil bulan & tahun dari filter
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Ambil transaksi sesuai bulan & tahun
$data = $conn->query("
    SELECT transaksi.*, user.username, produk.nama 
    FROM transaksi
    JOIN user ON user.id = transaksi.user_id
    JOIN produk ON produk.id = transaksi.produk_id
    WHERE MONTH(transaksi.created_at) = '$bulan'
    AND YEAR(transaksi.created_at) = '$tahun'
    ORDER BY transaksi.created_at DESC
");

// Hitung total pendapatan bulan itu
$total_query = $conn->query("
    SELECT SUM(total_harga) AS total
    FROM transaksi
    WHERE MONTH(created_at) = '$bulan'
    AND YEAR(created_at) = '$tahun'
");
$total = $total_query->fetch_assoc()['total'];
?>

<h2>Laporan Bulanan Transaksi</h2>

<form method="GET">
    <label>Pilih Bulan:</label>
    <select name="bulan">
        <?php 
        for ($i=1; $i<=12; $i++) {
            $val = str_pad($i, 2, "0", STR_PAD_LEFT);
            $selected = ($bulan == $val) ? "selected" : "";
            echo "<option value='$val' $selected>$val</option>";
        }
        ?>
    </select>

    <label>Pilih Tahun:</label>
    <select name="tahun">
        <?php 
        for ($i=2022; $i<=2030; $i++) {
            $selected = ($tahun == $i) ? "selected" : "";
            echo "<option value='$i' $selected>$i</option>";
        }
        ?>
    </select>

    <button type="submit">Tampilkan</button>
</form>

<br>

<h3>Transaksi Bulan <?= $bulan ?>/<?= $tahun ?></h3>

<table border="1" cellpadding="10">
<tr>
    <th>Invoice</th>
    <th>User</th>
    <th>Produk</th>
    <th>Qty</th>
    <th>Total Harga</th>
    <th>Tanggal</th>
</tr>

<?php 
if ($data->num_rows > 0) {
    while ($t = $data->fetch_assoc()) { ?>
        <tr>
            <td><?= $t['invoice_id'] ?></td>
            <td><?= $t['username'] ?></td>
            <td><?= $t['nama'] ?></td>
            <td><?= $t['qty'] ?></td>
            <td><?= number_format($t['total_harga']) ?></td>
            <td><?= $t['created_at'] ?></td>
        </tr>
<?php }} else { ?>
        <tr>
            <td colspan="6">Tidak ada transaksi bulan ini.</td>
        </tr>
<?php } ?>
</table>

<br>

<h3>Total Pendapatan Bulan Ini: 
    <strong>Rp <?= number_format($total ? $total : 0) ?></strong>
</h3>
