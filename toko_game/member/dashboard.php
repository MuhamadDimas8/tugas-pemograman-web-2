<?php
session_start();
include '../config/koneksi.php';

// Cek login
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['member_nama'];
$id_member = $_SESSION['member_id'];

// Ambil jumlah transaksi
$q_transaksi = $conn->query("SELECT COUNT(*) AS total FROM transaksi WHERE user_id='$id_member'");
$data_trx = $q_transaksi->fetch_assoc();
$total_transaksi = $data_trx['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Member</title>
    <style>
        body {
            font-family: Poppins, Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        .container {
            width: 80%;
            margin: auto;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            background: green;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-right: 10px;
        }

        .button:hover {
            background: darkgreen;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- WELCOME -->
    <div class="card">
        <h2>Halo, <?= ucfirst($nama) ?> 👋</h2>
        <p>Anda berhasil login sebagai member.</p>

        <div class="info-box">
            Total Transaksi Anda: 
            <strong><?= $total_transaksi ?></strong> pembelian
        </div>
    </div>

    <!-- MENU -->
    <div class="card">
        <h3>Menu Member</h3>

        <a class="button" href="riwayat.php">Riwayat Pembelian</a>
        <a class="button" href="../produk.php">Belanja Produk</a>
        <a class="button" href="logout.php" style="background:red;">Logout</a>
    </div>

</div>

</body>
</html>
