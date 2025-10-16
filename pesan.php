<?php
include 'koneksi.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$id_bus = $_GET['id'];
$id_user = $_SESSION['user_id'];

$conn->query("INSERT INTO reservasi (id_user, id_bus) VALUES ($id_user, $id_bus)");
header("Location: riwayat.php");
?>
