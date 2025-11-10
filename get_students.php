<?php
include "koneksi.php";
$result = mysqli_query($conn, "SELECT * FROM siswa");
$data = [];
while ($row = mysqli_fetch_assoc($result)) $data[] = $row;
echo json_encode($data);
?>
