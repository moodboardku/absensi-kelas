<?php
include "koneksi.php";
$nama = $_POST['nama'];
mysqli_query($conn, "INSERT INTO siswa (nama, status) VALUES ('$nama', 'tidak hadir')");
echo "Siswa '$nama' berhasil ditambahkan!";
?>
