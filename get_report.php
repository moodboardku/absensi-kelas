<?php
include "koneksi.php";

$type = $_GET['type'];
$data = [];

if ($type == "harian") {
    $query = "SELECT u.username AS nama, a.status, a.keterangan, a.waktu 
              FROM absensi a 
              JOIN users u ON a.user_id=u.id 
              WHERE DATE(a.waktu)=CURDATE()";
} elseif ($type == "mingguan") {
    $query = "SELECT u.username AS nama, a.status, a.keterangan, a.waktu 
              FROM absensi a 
              JOIN users u ON a.user_id=u.id 
              WHERE YEARWEEK(a.waktu, 1)=YEARWEEK(CURDATE(), 1)";
} else {
    $query = "SELECT u.username AS nama, a.status, a.keterangan, a.waktu 
              FROM absensi a JOIN users u ON a.user_id=u.id";
}

$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
