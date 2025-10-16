<?php
include 'koneksi.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$id_user = $_SESSION['user_id'];
$buses = $conn->query("SELECT * FROM bus ORDER BY tanggal");

if (isset($_POST['tambah'])) {
  $id_bus = $_POST['id_bus'];
  $conn->query("INSERT INTO reservasi (id_user, id_bus, tanggal_pesan) VALUES ($id_user, $id_bus, NOW())");
  header("Location: riwayat.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Pesanan</title>
<link rel="stylesheet" href="bus.css">
</head>
<body>
<nav>
  <a href="dashboard.php">Daftar Bus</a>
  <a href="riwayat.php">Riwayat</a>
  <a href="logout.php">Logout</a>
</nav>

<div class="container">
  <h2>🆕 Tambah Pesanan</h2>
  <form method="post">
    <label>Pilih Bus:</label>
    <select name="id_bus" required>
      <?php while($bus = $buses->fetch_assoc()): ?>
        <option value="<?= $bus['id'] ?>">
          <?= $bus['nama_bus'] ?> - <?= $bus['tujuan'] ?> (<?= $bus['tanggal'] ?>, <?= $bus['jam_berangkat'] ?>)
        </option>
      <?php endwhile; ?>
    </select>
    <br><br>
    <button name="tambah">Tambah Pesanan</button>
    <a href="riwayat.php" class="btn">Kembali</a>
  </form>
</div>
</body>
</html>
