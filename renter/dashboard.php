<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'penyewa') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penyewa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header h1 {
            color: #333;
            margin-bottom: 10px;
        }

        .menu {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .menu-item {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-decoration: none;
            color: #333;
            transition: transform 0.2s;
        }

        .menu-item:hover {
            transform: translateY(-2px);
        }

        .menu-icon {
            font-size: 40px;
            margin-bottom: 15px;
            display: block;
        }

        .menu-wide {
            grid-column: 1 / -1;
        }

        .logout {
            text-align: center;
        }

        .logout a {
            background: #dc3545;
            color: white;
            padding: 15px 30px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
        }

        @media (max-width: 600px) {
            .menu {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Dashboard Penyewa</h1>
            <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama']); ?></strong></p>
        </div>

        <div class="menu">
            <a href="penyewaan/index.php" class="menu-item">
                <span class="menu-icon">🚲</span>
                <h3>Cari & Pesan Motor</h3>
                <p>Lihat dan pesan motor</p>
            </a>

            <a href="penyewaan/history.php" class="menu-item">
                <span class="menu-icon">📜</span>
                <h3>Riwayat Penyewaan</h3>
                <p>Lihat riwayat penyewaan</p>
            </a>

            <a href="laporan/pembayaran.php" class="menu-item menu-wide">
                <span class="menu-icon">🧾</span>
                <h3>Riwayat Pembayaran</h3>
                <p>Lihat riwayat pembayaran Anda</p>
            </a>
        </div>

        <div class="logout">
            <a href="../logout.php">Logout</a>
        </div>
    </div>
</body>
</html>