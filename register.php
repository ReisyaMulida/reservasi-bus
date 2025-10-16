<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $conn->query("INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$password')");
  header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Akun</title>
<link rel="stylesheet" href="bus.css">
</head>
<body>
<div class="container">
  <h2>🚌 Daftar Akun</h2>
  <form method="post">
    <input type="text" name="nama" placeholder="Nama Lengkap" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="register">Daftar</button>
    <p>Sudah punya akun? <a href="login.php">Login</a></p>
  </form>
</div>
</body>
</html>
