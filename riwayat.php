<?php
include 'koneksi.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$id_user = $_SESSION['user_id'];
$result = $conn->query("
  SELECT r.id AS id_reservasi, b.nama_bus, b.tujuan, b.tanggal, b.jam_berangkat, b.harga, r.tanggal_pesan
  FROM reservasi r
  JOIN bus b ON r.id_bus = b.id
  WHERE r.id_user = $id_user
  ORDER BY r.tanggal_pesan DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Pesanan</title>
<link rel="stylesheet" href="bus.css">
</head>
<body>
<nav>
  <a href="dashboard.php">Daftar Bus</a>
  <a href="logout.php">Logout</a>
</nav>
<div class="container">
  <h2>🧾 Riwayat Pemesanan</h2>
  <table>
    <tr>
      <th>Bus</th>
      <th>Tujuan</th>
      <th>Tanggal</th>
      <th>Jam</th>
      <th>Harga</th>
      <th>Tanggal Pesan</th>
      <th>Aksi</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['nama_bus'] ?></td>
      <td><?= $row['tujuan'] ?></td>
      <td><?= $row['tanggal'] ?></td>
      <td><?= $row['jam_berangkat'] ?></td>
      <td>Rp<?= number_format($row['harga'],0,',','.') ?></td>
      <td><?= $row['tanggal_pesan'] ?></td>
      <td>
        <a class="btn edit" href="edit_pesan.php?id=<?= $row['id_reservasi'] ?>">Edit</a>
        <a class="btn delete" href="hapus_pesan.php?id=<?= $row['id_reservasi'] ?>" onclick="return confirm('Yakin mau hapus pesanan ini?')">Hapus</a>
        
      </td>
    </tr>
    <?php endwhile; ?>
