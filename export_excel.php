<?php
include "koneksi.php";

$nama_filter = isset($_GET['nama']) ? $_GET['nama'] : '';
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_absensi.xls");

echo "Nama\tStatus\tKeterangan\tWaktu\n";

$query = "SELECT u.username, a.status, a.keterangan, a.waktu 
          FROM absensi a 
          JOIN users u ON a.user_id=u.id
          WHERE 1=1";

if ($nama_filter != '') {
    $query .= " AND u.username LIKE '%$nama_filter%'";
}

if ($tgl_awal != '' && $tgl_akhir != '') {
    $query .= " AND DATE(a.waktu) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

$query .= " ORDER BY a.waktu DESC";

$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['username'] . "\t" . $row['status'] . "\t" . $row['keterangan'] . "\t" . $row['waktu'] . "\n";
}
?>
