<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../config.php'; // koneksi database

// === 1. Total Users ===
$resUsers = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$totalUsers = mysqli_fetch_assoc($resUsers)['total'];

// === 2. Motor Tersedia ===
$resMotor = mysqli_query($conn, "SELECT COUNT(*) AS total FROM motor WHERE status='tersedia'");
$motorTersedia = mysqli_fetch_assoc($resMotor)['total'];

// === 3. Penyewaan Aktif ===
$resPenyewaan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM penyewaan WHERE status='disewa'");
$penyewaanAktif = mysqli_fetch_assoc($resPenyewaan)['total'];

// === 4. Pendapatan Pemilik Hari Ini ===
$resPendapatanPemilik = mysqli_query($conn, "
    SELECT COALESCE(SUM(bh.bagi_hasil_pemilik),0) AS total_pemilik
    FROM bagi_hasil bh
    WHERE DATE(bh.tanggal) = CURDATE()
");
$rowPendapatanPemilik = mysqli_fetch_assoc($resPendapatanPemilik);
$totalPemilikHariIni = $rowPendapatanPemilik['total_pemilik'] ?? 0;

// === 5. Grafik Penyewaan 7 Hari Terakhir ===
$resGrafik = mysqli_query($conn, "
    SELECT DATE(tanggal_mulai) AS tgl, COUNT(*) AS jumlah
    FROM penyewaan
    WHERE tanggal_mulai >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(tanggal_mulai)
    ORDER BY tgl ASC
");

$labels = [];
$dataGrafik = [];
while ($row = mysqli_fetch_assoc($resGrafik)) {
    $labels[] = $row['tgl'];
    $dataGrafik[] = $row['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; }

        /* Navbar */
        .navbar {
            background: #333; color: white; padding: 15px 20px;
            position: fixed; top: 0; width: 100%; z-index: 1000;
        }
        .navbar h2 { margin: 0; font-size: 20px; }
        .menu-toggle { display: none; }

        /* Sidebar */
        .sidebar {
            position: fixed; top: 60px; left: 0;
            width: 250px; height: calc(100vh - 60px);
            background: #2c3e50; padding-top: 20px;
        }
        .sidebar ul { list-style: none; }
        .sidebar ul li { margin: 5px 0; }
        .sidebar ul li a {
            display: block; padding: 15px 20px; color: white;
            text-decoration: none; transition: background 0.3s;
        }
        .sidebar ul li a:hover { background: #34495e; }
        .logout { background: #e74c3c; }
        .logout:hover { background: #c0392b; }

        /* Main Content */
        .main-content { margin-left: 250px; margin-top: 60px; padding: 30px; }
        .welcome {
            background: white; padding: 30px; border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); margin-bottom: 20px;
        }

        /* Stats */
        .stats-container {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px; margin-bottom: 30px;
        }
        .stat-box {
            background: white; padding: 20px; border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center; border-left: 4px solid #007bff;
        }
        .stat-box h3 { color: #666; font-size: 14px; margin-bottom: 10px; text-transform: uppercase; }
        .stat-number { font-size: 24px; font-weight: bold; color: #333; }

        /* Chart */
        .chart-container {
            background: white; padding: 20px; border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); margin-bottom: 30px;
        }
        .chart-container h3 { margin-bottom: 20px; color: #333; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <h2>Dashboard Admin</h2>
        <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <ul>
            <li><a href="users/index.php">📋 Kelola Users</a></li>
            <li><a href="motors/index.php">🚲 Verifikasi Motor & Set Tarif</a></li>
            <li><a href="tarif/index.php">📊 Laporan Penyewaan</a></li>
            <li><a href="penyewaan/manage.php">📋 Manajemen Penyewaan</a></li>
            <li><a href="transaksi/index.php">💰 Transaksi</a></li>
            <li><a href="laporan/index.php">📈 Laporan</a></li>
            <li><a href="../logout.php" class="logout">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="welcome">
            <h1>Selamat datang Admin, <?= htmlspecialchars($_SESSION['nama']); ?>!</h1>
            <p>Kelola sistem rental motor Anda dengan mudah.</p>
        </div>

        <!-- Stats -->
        <div class="stats-container">
            <div class="stat-box">
                <h3>Total Users</h3>
                <div class="stat-number"><?= $totalUsers; ?></div>
            </div>
            <div class="stat-box">
                <h3>Motor Tersedia</h3>
                <div class="stat-number"><?= $motorTersedia; ?></div>
            </div>
            <div class="stat-box">
                <h3>Penyewaan Aktif</h3>
                <div class="stat-number"><?= $penyewaanAktif; ?></div>
            </div>
            <div class="stat-box">
                <h3>Pendapatan Pemilik Hari Ini</h3>
                <div class="stat-number">Rp <?= number_format($totalPemilikHariIni, 0, ',', '.'); ?></div>
            </div>
        </div>

        <!-- Chart -->
        <div class="chart-container">
            <h3>Grafik Penyewaan 7 Hari Terakhir</h3>
            <canvas id="rentalChart" width="400" height="200"></canvas>
        </div>
    </div>

    <!-- Script Chart -->
    <script>
    const ctx = document.getElementById('rentalChart').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Jumlah Penyewaan',
                data: <?= json_encode($dataGrafik) ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Jumlah Penyewaan' }
                },
                x: {
                    title: { display: true, text: 'Tanggal' }
                }
            }
        }
    });
    </script>
</body>
</html>
