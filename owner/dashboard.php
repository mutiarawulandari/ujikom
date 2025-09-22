<?php
session_start();
include '../config.php'; // koneksi database

// pastikan hanya pemilik yang bisa akses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'pemilik') {
    header("Location: ../login.php");
    exit;
}

$pemilikId = $_SESSION['user_id'];

// Total motor
$q = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM motor WHERE pemilik_id=$pemilikId");
$totalMotor = mysqli_fetch_assoc($q)['jml'];

// Tersedia
$q = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM motor WHERE pemilik_id=$pemilikId AND status='tersedia'");
$tersedia = mysqli_fetch_assoc($q)['jml'];

// Disewa
$q = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM motor WHERE pemilik_id=$pemilikId AND status='disewa'");
$disewa = mysqli_fetch_assoc($q)['jml'];

// Pendapatan (total bagi hasil pemilik)
$q = mysqli_query($conn, "
    SELECT COALESCE(SUM(bagi_hasil_pemilik),0) AS total
    FROM bagi_hasil 
    JOIN penyewaan ON bagi_hasil.penyewaan_id = penyewaan.id
    WHERE penyewaan.penyewaan_id = $pemilikId
");
$pendapatan = mysqli_fetch_assoc($q)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .header { background: white; padding: 30px; border-radius: 10px; text-align: center;
                  margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header h1 { color: #333; margin-bottom: 10px; }
        .menu { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .menu-item { background: white; padding: 30px; border-radius: 10px; text-align: center;
                     box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-decoration: none; color: #333;
                     transition: transform 0.2s; }
        .menu-item:hover { transform: translateY(-2px); }
        .menu-icon { font-size: 40px; margin-bottom: 15px; display: block; }
        .stats { background: white; padding: 30px; border-radius: 10px; margin-bottom: 20px;
                 box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stats h2 { text-align: center; margin-bottom: 20px; color: #333; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; text-align: center; }
        .stat-item { padding: 20px; background: #667eea; color: white; border-radius: 8px; }
        .stat-number { font-size: 24px; font-weight: bold; margin-bottom: 5px; }
        .logout { text-align: center; }
        .logout a { background: #dc3545; color: white; padding: 15px 30px; border-radius: 5px;
                    text-decoration: none; display: inline-block; }
        @media (max-width: 600px) {
            .menu { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Dashboard Pemilik</h1>
            <p>Kelola rental motor Anda</p>
        </div>

        <div class="menu">
            <a href="motor/index.php" class="menu-item">
                <span class="menu-icon">🚲</span>
                <h3>Kelola Motor</h3>
                <p>Tambah dan edit motor</p>
            </a>
            <a href="laporan/pendapatan.php" class="menu-item">
                <span class="menu-icon">📊</span>
                <h3>Laporan</h3>
                <p>Lihat pendapatan</p>
            </a>
        </div>

        <div class="stats">
            <h2>Statistik Hari Ini</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number"><?= $totalMotor ?></div>
                    <div>Total Motor</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?= $tersedia ?></div>
                    <div>Tersedia</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?= $disewa ?></div>
                    <div>Disewa</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">Rp <?= number_format($pendapatan, 0, ',', '.') ?></div>
                    <div>Pendapatan</div>
                </div>
            </div>
        </div>

        <div class="logout">
            <a href="../logout.php">Logout</a>
        </div>
    </div>
</body>
</html>
