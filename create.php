<?php
include 'koneksi.php';
if(isset($_POST['submit'])){
    $nama = $_POST['nama_dokter'];
    $tgl  = $_POST['tgl_dokter'];
    $conn->query("INSERT INTO dokter (nama_dokter, tgl_dokter) VALUES ('$nama', '$tgl')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Dokter</title>
<style>
body { font-family: Arial; background:#f2f2f2; padding:20px; }
form { width:400px; margin:50px auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
input[type=text], input[type=date] { width:100%; padding:10px; margin:5px 0 15px; }
input[type=submit] { padding:10px 20px; background:#4CAF50; color:#fff; border:none; cursor:pointer; border-radius:4px; }
</style>
</head>
<body>
<h1>Tambah Dokter</h1>
<form method="post">
<label>Nama Dokter:</label>
<input type="text" name="nama_dokter" required>
<label>Tanggal Dokter:</label>
<input type="date" name="tgl_dokter" required>
<input type="submit" name="submit" value="Simpan">
</form>
</body>
</html>
