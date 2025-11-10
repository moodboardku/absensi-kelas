<?php
session_start();
include "koneksi.php";

// pastikan hanya guru yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'guru') {
    header("Location: login.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📈 Laporan Kehadiran</title>
    <link rel="stylesheet" href="style.css">
    <script src="laporan.js" defer></script>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>📚 Sistem Absensi Kelas</h1>
        <p>Kelola kehadiran siswa dengan mudah dan efisien</p>
        <p id="currentDateTime"></p>
    </div>

    <div class="nav-tabs">
        <button class="nav-tab active">Laporan</button>
        <a href="admin_guru.php" class="nav-tab">⬅️ Kembali ke Panel</a>
    </div>

    <div id="report" class="tab-content active">
        <div class="card">
            <h2>📈 Laporan Kehadiran</h2>
            <div class="quick-actions">
                <button class="btn" onclick="generateDailyReport()">Laporan Harian</button>
                <button class="btn" onclick="generateWeeklyReport()">Laporan Mingguan</button>
                <button class="btn btn-warning" onclick="clearAllData()">Reset Data</button>
            </div>
            
            <div id="reportContent">
                <p>Pilih jenis laporan yang ingin dilihat.</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
