<?php
include "koneksi.php";
$id = $_POST['id'];
$status = $_POST['status'];
mysqli_query($conn, "UPDATE siswa SET status='$status' WHERE id=$id");
?>
