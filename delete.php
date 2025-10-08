<?php
include 'koneksi.php';
$id = $_GET['id'];
$conn->query("DELETE FROM dokter WHERE id_dokter=$id");
$conn->close();
header("Location: index.php");
?>
