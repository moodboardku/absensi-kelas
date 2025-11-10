<?php
$host = "localhost";
$user = "root"; // sesuaikan username MySQL
$pass = "";     // sesuaikan password MySQL
$db   = "db_absensi";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
