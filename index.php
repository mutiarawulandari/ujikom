<?php
session_start();
// Kalau sudah login langsung arahkan ke dashboard sesuai role
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
        exit;
    } elseif ($_SESSION['role'] == 'pemilik') {
        header("Location: pemilik/dashboard.php");
        exit;
    } elseif ($_SESSION['role'] == 'penyewa') {
        header("Location: penyewa/dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Sistem Penyewaan Motor</title>
  <style>
    body { font-family: Arial, sans-serif; margin:0; background:#f0f2f5; }
    header { background:#007bff; color:white; padding:30px; text-align:center; }
    header h1 { margin:0; }
    .container { text-align:center; padding:50px 20px; }
    .btn {
      display:inline-block; margin:10px; padding:15px 25px; 
      border-radius:8px; text-decoration:none; font-weight:bold;
    }
    .btn-login { background:#28a745; color:white; }
    .btn-register { background:#ffc107; color:black; }
    footer { background:#222; color:#aaa; text-align:center; padding:20px; margin-top:50px; }
  </style>
</head>
<body>
<header>
  <h1>🚲 Sistem Penyewaan Motor</h1>
  <p>Solusi cepat dan mudah untuk rental motor</p>
</header>

<div class="container">
  <h2>Selamat Datang</h2>
  <p>Silakan login atau daftar untuk mulai menggunakan layanan.</p>
  <a href="login.php" class="btn btn-login">🔑 Login</a>
  <a href="register.php" class="btn btn-register">📝 Register</a>
</div>

<footer>
  <p>&copy; <?= date('Y') ?> Sistem Penyewaan Motor</p>
</footer>
</body>
</html>
