<?php
require 'dompdf/autoload.inc.php';
include "koneksi.php";

use Dompdf\Dompdf;

$nama_filter = isset($_GET['nama']) ? $_GET['nama'] : '';
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';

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

$html = "<h2 style='text-align:center;'>Laporan Absensi</h2>";
$html .= "<table border='1' cellspacing='0' cellpadding='6' width='100%'>
            <tr>
                <th>Nama</th>
                <th>Status</th>
                <th>Keterangan</th>
                <th>Waktu</th>
            </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    $html .= "<tr>
                <td>{$row['username']}</td>
                <td>{$row['status']}</td>
                <td>{$row['keterangan']}</td>
                <td>{$row['waktu']}</td>
              </tr>";
}

$html .= "</table>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("laporan_absensi.pdf", array("Attachment" => 1));
?>
