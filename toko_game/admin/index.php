<?php
session_start();
require '../config/koneksi.php';

// CEK SESSION ADMIN
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}

// ambil total produk
$totalProduk = 0;
$qProduk = $conn->query("SELECT COUNT(*) AS jml FROM produk");
if ($qProduk && $qProduk->num_rows > 0) {
    $totalProduk = $qProduk->fetch_assoc()['jml'];
}

// ambil total member
$totalMember = 0;
$qMember = $conn->query("SELECT COUNT(*) AS jml FROM member");
if ($qMember && $qMember->num_rows > 0) {
    $totalMember = $qMember->fetch_assoc()['jml'];
}

// ambil total transaksi sukses bulan ini
$totalBulanIni = 0;
$qTransaksi = $conn->query("
    SELECT SUM(total_harga) AS total 
    FROM transaksi 
    WHERE MONTH(created_at)=MONTH(NOW()) 
    AND YEAR(created_at)=YEAR(NOW())
    AND status='Selesai'
");
if ($qTransaksi && $qTransaksi->num_rows > 0) {
    $totalBulanIni = $qTransaksi->fetch_assoc()['total'] ?? 0;
}

// ambil data produk
$res = $conn->query("SELECT * FROM produk ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard Admin - GameStore.id</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    :root {
      --red: #d63031;
      --dark-red: #b91c1c;
      --gray-bg: #f1f2f6;
      --text: #222;
      --white: #fff;
      --shadow: rgba(0,0,0,0.12);
    }
    body {
      background: var(--gray-bg);
      font-family: 'Poppins', sans-serif;
      margin: 0;
    }
    header {
      background: var(--red);
      color: var(--white);
      padding: 20px;
      text-align: center;
      font-size: 24px;
      font-weight: 600;
    }
    .container {
      max-width: 1100px;
      margin: 25px auto;
      background: var(--white);
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 14px var(--shadow);
    }
    .stats {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 15px;
      margin-bottom: 30px;
    }
    .stat-box {
      background: var(--red);
      color: white;
      padding: 15px;
      border-radius: 10px;
      text-align: center;
    }
    .stat-box p {
      font-size: 28px;
      font-weight: bold;
      margin: 5px 0 0;
    }
    .nav-links {
      display: flex;
      gap: 10px;
      margin-bottom: 30px;
    }
    .nav-links a {
      background: black;
      color: white;
      padding: 10px;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    table th {
      background: #eee;
    }
    th, td {
      padding: 10px;
      border: 1px solid #ddd;
    }
    a.aksi-btn {
      padding: 6px 10px;
      font-size: 12px;
      border-radius: 4px;
      color: #fff;
      text-decoration: none;
      font-weight: bold;
    }
    .edit { background: #0d6efd; }
    .hapus { background: var(--dark-red); }
    footer {
      margin-top: 40px;
      text-align: center;
      font-size: 13px;
      color: gray;
    }
  </style>
</head>
<body>

<header>
    🕹️ Dashboard Admin - GameStore
    <br>
    <small>Selamat datang, <b><?= htmlspecialchars($_SESSION['admin_nama']) ?></b></small>
</header>

<div class="container">

  <div class="stats">
    <div class="stat-box">
      <h4>Total Produk</h4>
      <p><?= $totalProduk ?></p>
    </div>

    <div class="stat-box">
      <h4>Total Member</h4>
      <p><?= $totalMember ?></p>
    </div>

    <div class="stat-box">
      <h4>Penjualan Bulan Ini</h4>
      <p>Rp <?= number_format($totalBulanIni, 0, ',', '.') ?></p>
    </div>

  </div>

  <div class="nav-links">
    <a href="member.php">Kelola Member</a>
    <a href="riwayat_admin.php">Riwayat Transaksi</a>
    <a href="laporan.php">Laporan Penjualan</a>
    <a href="logout.php">Logout</a>
  </div>

  <h2>Kelola Produk</h2>
  <br>
  <a href="tambah.php" class="aksi-btn edit">+ Tambah Produk</a>
  <br><br>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama Produk</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($p = $res->fetch_assoc()): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><?= htmlspecialchars($p['nama']) ?></td>
          <td><?= htmlspecialchars($p['kategori']) ?></td>
          <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
          <td>
            <a href="edit.php?id=<?= $p['id'] ?>" class="aksi-btn edit">Edit</a>
            <a href="hapus.php?id=<?= $p['id'] ?>" class="aksi-btn hapus"
               onclick="return confirm('Yakin ingin menghapus produk ini?')">
                Hapus
            </a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</div>

<footer>
  © <?= date('Y') ?> GameStore Admin Panel
</footer>

</body>
</html>
