<?php
include 'koneksi.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$id = $_GET['id'];
$conn->query("DELETE FROM reservasi WHERE id = $id");
header("Location: riwayat.php");
?>
