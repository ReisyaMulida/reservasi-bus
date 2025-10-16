<?php
include 'koneksi.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$buses = $conn->query("SELECT * FROM bus ORDER BY tanggal");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Bus</title>
<link rel="stylesheet" href="bus.css">
</head>
<body>
<nav>
  <span>Selamat datang, <?= $_SESSION['nama'] ?>!</span>
  <a href="riwayat.php">Riwayat</a>
  <a href="logout.php">Logout</a>
</nav>

<div class="container">
  <h2>🚌 Daftar Bus Tersedia</h2>
  <table>
    <tr>
      <th>Nama Bus</th>
      <th>Tujuan</th>
      <th>Tanggal</th>
      <th>Jam</th>
      <th>Harga</th>
      <th>Aksi</th>
    </tr>
    <?php while($row = $buses->fetch_assoc()): ?>
    <tr>
      <td><?= $row['nama_bus'] ?></td>
      <td><?= $row['tujuan'] ?></td>
      <td><?= $row['tanggal'] ?></td>
      <td><?= $row['jam_berangkat'] ?></td>
      <td>Rp<?= number_format($row['harga'],0,',','.') ?></td>
      <td><a href="pesan.php?id=<?= $row['id'] ?>" class="btn">Pesan</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>
