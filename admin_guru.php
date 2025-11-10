<?php
session_start();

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
        <link rel="stylesheet" href="style.css">
        <script src="scriptt.js"></script>
        <script src="laporan.js"></script>
        <title>📚 Sistem Absensi Kelas</title>
    </head>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #c4979f, #b07b84);
        color: #fff;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 900px;
        margin: 40px auto;
        background: #b37d86;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.3);
    }

    .header {
        text-align: center;
        margin-bottom: 20px;
    }

    .header h1 {
        color: #ffd3b6;
    }

    .nav-tabs {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .nav-tab, .logout {
        background: #d77a8a;
        color: white;
        border: none;
        padding: 10px 16px;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.3s;
    }

    .nav-tab:hover, .logout:hover {
        background: #c76a7b;
    }

    .nav-tab.active {
        background: #9c5c7a;
    }

    .card {
        background: #9c5c7a;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .quick-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 15px;
    }

    .btn {
        background: #f7b693;
        color: #5c3c45;
        border: none;
        padding: 10px 15px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        transition: background 0.3s;
    }

    .btn:hover {
        background: #ffc9a9;
    }

    .btn-success {
        background: #e3a6a1;
    }

    .btn-warning {
        background: #ffd3b6;
        color: #4a2e32;
    }

    .form-group {
        margin-bottom: 15px;
    }

    input {
        width: 100%;
        padding: 8px;
        border-radius: 5px;
        border: none;
        margin-top: 5px;
        background: #a56b78;
        color: #fff;
    }

    input::placeholder {
        color: #f1d2d8;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 10px;
        text-align: center;
    }

    .stat-card {
        background: #a66a7a;
        padding: 10px;
        border-radius: 8px;
    }

    .stat-number {
        font-size: 20px;
        font-weight: bold;
        color: #ffd3b6;
    }

    .student-list {
        margin-top: 15px;
    }

    .student-item {
        background: #a66a7a;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 5px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .student-item select {
        padding: 5px;
        border-radius: 4px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    table, th, td {
        border: 1px solid #8f5b63;
    }

    th, td {
        padding: 10px;
        text-align: left;
    }

    th {
        background: #d77a8a;
        color: white;
    }

    tr:nth-child(even) {
        background: #a66a7a;
    }

    .footer {
        margin-top: 15px;
        font-size: 13px;
        color: #f8d8d8;
        text-align: center;
    }

    .error-message {
        color: #ffb3b3;
        font-size: 14px;
        margin-bottom: 15px;
    }
        table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        border-radius: 8px;
        overflow: hidden;
    }

    th, td {
        padding: 12px 10px;
        text-align: center;
    }

    th {
        background: #b56979; /* ungu-pink lembut */
        color: #ffe0c6; /* teks peach */
        font-weight: bold;
    }

    td {
        background: #dca7a7; /* warna isi tabel */
        color: #4a2e32; /* teks gelap agar terbaca */
    }

    tr:nth-child(even) td {
        background: #e6b3b3; /* sedikit lebih terang untuk selang-seling */
    }

    tr:hover td {
        background: #f5c5c5; /* efek hover lembut */
    }

    .logout {
        background: #d77a8a;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
    }

    .logout:hover {
        background: #c76a7b;
    }
</style>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Sistem Absensi Kelas</h1>
            <p>Kelola kehadiran siswa dengan mudah dan efisien</p>
            <p id="currentDateTime"></p>
        </div>

        <!-- Tab Admin/Guru -->
        <div id="admin" class="tab-content active">
            <div class="card">
                <h2>🎓 Panel Admin/Guru</h2>
                <div class="quick-actions">
                    <button class="btn btn-success" onclick="startAttendance()">Mulai Sesi Absensi</button>
                    <button class="btn btn-warning" onclick="endAttendance()">Tutup Sesi Absensi</button>
                    <button class="btn" onclick="exportData()">Export Data</button>
                </div>

                <div class="form-group">
                    <label for="className">Nama Kelas:</label>
                    <input type="text" id="className" placeholder="Contoh: XII TKJ 3" value="XII TKJ 3">
                </div>

                <div class="form-group">
                    <label for="subject">Mata Pelajaran:</label>
                    <input type="text" id="subject" placeholder="" value="">
                </div>

                <div id="adminAlert"></div>
                <div id="sessionStatus"></div>
            </div>

        <!-- Tab Laporan -->
        <div id="report" class="tab-content">
            <div class="card">
                <h2>📈 Laporan Kehadiran</h2>
                <div class="quick-actions">
                    <button class="btn" onclick="generateDailyReport()">Laporan Harian</button>
                    <button class="btn" onclick="generateWeeklyReport()">Laporan Mingguan</button>
                    <button class="btn" onclick="clearAllData()">Reset Data</button>
                </div>
                
                <div id="reportContent">
                    <p>Pilih jenis laporan yang ingin dilihat.</p>
                </div>
            </div>
        </div>
            <a href="logout.php" class="logout">Logout</a> <div class="footer" align="center">© 2025 Sistem Absensi Sekolah By 12 TKJ 3</div>
    </>
</body>
</html>
