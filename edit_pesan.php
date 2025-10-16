<?php
include 'koneksi.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$id = $_GET['id'];
$query = $conn->query("
  SELECT r.id, b.id AS id_bus, b.nama_bus, b.tujuan, b.tanggal, b.jam_berangkat, b.harga
  FROM reservasi r
  JOIN bus b ON r.id_bus = b.id
  WHERE r.id = $id
");
$data = $query->fetch_assoc();

if (isset($_POST['update'])) {
  $id_bus = $_POST['id_bus'];
  $conn->query("UPDATE reservasi SET id_bus = $id_bus WHERE id = $id");
  header("Location: riwayat.php");
}
$buses = $conn->query("SELECT * FROM bus");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pesanan</title>
<link rel="stylesheet" href="futsal.css">
</head>
<body>
<div class="container">
  <h2>✏️ Edit Pesanan</h2>
  <form method="post">
    <label>Pilih Bus Baru:</label>
    <select name="id_bus" required>
      <?php while($bus = $buses->fetch_assoc()): ?>
        <option value="<?= $bus['id'] ?>" <?= $bus['id']==$data['id_bus']?'selected':'' ?>>
          <?= $bus['nama_bus'] ?> - <?= $bus['tujuan'] ?> (<?= $bus['tanggal'] ?>, <?= $bus['jam_berangkat'] ?>)
        </option>
      <?php endwhile; ?>
    </select>
    <br><br>
    <button name="update">Simpan Perubahan</button>
    <a href="riwayat.php" class="btn">Kembali</a>
  </form>
</div>
</body>
</html>
