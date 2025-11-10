<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.php");
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];

    $query = "INSERT INTO absensi (user_id, status, keterangan) VALUES ('$user_id', '$status', '$keterangan')";
    mysqli_query($conn, $query);
    $pesan = "Absensi berhasil dicatat!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portal Siswa</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #e5bfc0ff, #c0aba6ff);
      color: #fff;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background: #B5828C;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.6);
      width: 100%;
      max-width: 400px;
      text-align: center;
      position: relative;
    }

    .alert {
      background: #a82d71ff (0, 230, 184, 0.1);
      color: #fff;
      padding: 12px 15px;
      border-radius: 8px;
      border: 1px solid rgba(208, 86, 169, 0.69);
      margin-bottom: 20px;
      font-weight: 500;
      font-size: 15px;
      box-shadow: 0 0 12px rgba(228, 82, 194, 0.3);
      animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-10px);}
      to {opacity: 1; transform: translateY(0);}
    }

    h2 {
      color: #FFCDB2;
      margin-bottom: 25px;
      font-size: 24px;
    }

    form {
      width: 100%;
    }

    label {
      display: block;
      text-align: left;
      margin-bottom: 8px;
      font-weight: bold;
      color: #ccc;
    }

    select,
    input[type="text"] {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 6px;
      background: #985c7dff;
      color: #fff;
      margin-bottom: 20px;
      outline: none;
      font-size: 15px;
      box-sizing: border-box;
      transition: border 0.2s, box-shadow 0.2s;
    }

    select:focus,
    input[type="text"]:focus {
      border: 1px solid #DBB5B5;
      box-shadow: 0 0 8px #fff (0, 230, 184, 0.6);
    }

    button {
      background: #fab58fff;
      color: #fff;
      border: none;
      padding: 12px;
      width: 100%;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      font-weight: bold;
      transition: background 0.3s, transform 0.2s;
    }

    button:hover {
      background: #fab58fff;
      transform: translateY(-2px);
    }

    a {
      display: inline-block;
      margin-top: 20px;
      color: #FFCDB2;
      text-decoration: none;
      font-weight: bold;
      transition: color 0.3s;
    }

    a:hover {
      color: #fab58fff;
    }
  </style>
</head>
<body>
  <div class="container">
    <?php if ($pesan): ?>
      <div class="alert"> <?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <h2>Portal Siswa</h2>

    <form method="POST">
      <label for="status">Status Kehadiran:</label>
      <select name="status" id="status" required>
        <option value="">-- Pilih Status --</option>
        <option value="Hadir">Hadir</option>
        <option value="Izin">Izin</option>
        <option value="Sakit">Sakit</option>
        <option value="Alpa">Alpa</option>
      </select>

      <label for="keterangan">Keterangan:</label>
      <input type="text" id="keterangan" name="keterangan" placeholder="Masukkan keterangan...">

      <button type="submit">Submit Absensi</button>
    </form>

    <a href="logout.php">Logout</a> 
    <p><div class="footer" align="center">© 2025 Sistem Absensi Sekolah By 12 TKJ 3</div></p>
  </div>
</body>
</html>
