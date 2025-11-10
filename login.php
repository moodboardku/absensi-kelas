<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Sistem Absensi</title>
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

  .login-container {
    background: #B5828C;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.6);
    width: 100%;
    max-width: 400px;
    text-align: center;
    position: relative;
  }

  .login-container h2 {
    color: #FFCDB2;
    margin-bottom: 25px;
    font-size: 24px;
  }

  .form-group {
    margin-bottom: 20px;
    text-align: left;
  }

  label {
    display: block;
    font-weight: bold;
    color: #ccc;
    margin-bottom: 8px;
  }

  input[type="text"],
  input[type="password"] {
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

  input[type="text"]:focus,
  input[type="password"]:focus {
    border: 1px solid #DBB5B5;
    box-shadow: 0 0 8px rgba(255, 255, 255, 0.6);
  }

  input::placeholder {
    color: #d8bfc5;
  }

  .btn-login {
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

  .btn-login:hover {
    background: #f9a87aff;
    transform: translateY(-2px);
  }

  .error-message {
    background: rgba(168, 45, 113, 0.3);
    color: #fff;
    padding: 10px;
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

  .footer {
    margin-top: 20px;
    font-size: 13px;
    color: #ffffff;
  }
</style>
</head>
<body>
  <div class="login-container">
    <h2>Login Sistem Absensi</h2>

    <!-- Pesan error (opsional) -->
    <?php if (isset($_GET['error'])): ?>
      <div class="error-message"><?= htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <form action="login_process.php" method="POST">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Masukkan username..." required>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password..." required>
      </div>
      <button type="submit" class="btn-login">Login</button>
    </form>

    <div class="footer">© 2025 Sistem Absensi Sekolah By 12 TKJ 3</div>
  </div>
</body>
</html>
