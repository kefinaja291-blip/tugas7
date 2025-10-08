<?php
include 'koneksi.php';
$result = $conn->query("SELECT * FROM dokter");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Dokter</title>
<style>
body { font-family: Arial; background:#f2f2f2; padding:20px; }
h1 { text-align:center; }
table { width:70%; margin:20px auto; border-collapse:collapse; background:#fff; }
th, td { padding:12px; border:1px solid #ddd; text-align:center; }
th { background:#4CAF50; color:white; }
tr:nth-child(even) { background:#f9f9f9; }
a { text-decoration:none; color:#fff; background:#4CAF50; padding:5px 10px; border-radius:4px; }
a.delete { background:#f44336; }
</style>
</head>
<body>
<h1>Daftar Dokter</h1>
<a href="create.php">Tambah Dokter</a>
<table>
<tr>
<th>ID Dokter</th>
<th>Nama Dokter</th>
<th>Tanggal Dokter</th>
<th>Aksi</th>
</tr>
<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
                <td>{$row['id_dokter']}</td>
                <td>{$row['nama_dokter']}</td>
                <td>{$row['tgl_dokter']}</td>
                <td>
                    <a href='update.php?id={$row['id_dokter']}'>Edit</a> 
                    <a class='delete' href='delete.php?id={$row['id_dokter']}' onclick='return confirm(\"Hapus data?\")'>Hapus</a>
                </td>
              </tr>";
    }
}else{
    echo "<tr><td colspan='4'>Tidak ada data</td></tr>";
}
$conn->close();
?>
</table>
</body>
</html>
