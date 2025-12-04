<?php
$host = "127.0.0.1";
$user = "root";
$pass = "Mysqlsilpi1!";
$db   = "Shuttle_Kampus"; 

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>