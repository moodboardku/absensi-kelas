<?php
include "koneksi.php";
mysqli_query($conn, "TRUNCATE TABLE absensi");
echo "Data absensi berhasil dihapus!";
?>
