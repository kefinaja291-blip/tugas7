<?php
$host = "localhost";
$user = "xiirpl3-27";
$pass = "0081427913"; // ganti jika ada password
$db   = "db_xiirpl3-27_1";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>

