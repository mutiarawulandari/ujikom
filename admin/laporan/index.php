<?php
session_start();
if ($_SESSION['role'] != 'admin') {
  header("Location: ../login.php");
  exit;
}
include '../../config.php';

// === 1. Total Motor & Motor Disewa ===
$resTotalMotor = mysqli_query($conn, "SELECT COUNT(*) AS total FROM motor");
$totalMotors = mysqli_fetch_assoc($resTotalMotor)['total'];

$resDisewa = mysqli_query($conn, "SELECT COUNT(*) AS total FROM penyewaan WHERE status='disetujui'");
$totalDisewa = mysqli_fetch_assoc($resDisewa)['total'];

// === 2. Pendapatan Pemilik & Admin ===
$resPendapatan = mysqli_query($conn, "
    SELECT 
        SUM(bh.bagi_hasil_pemilik) AS total_pemilik,
        SUM(bh.bagi_hasil_admin) AS total_admin
    FROM bagi_hasil bh
");

$rowPendapatan = mysqli_fetch_assoc($resPendapatan);

$totalPemilik = $rowPendapatan['total_pemilik'] ?? 0;
$totalAdmin   = $rowPendapatan['total_admin'] ?? 0;


// === 3. Grafik Penyewaan per Bulan ===
$resGrafik = mysqli_query($conn, "
    SELECT DATE_FORMAT(tanggal_mulai, '%Y-%m') AS bulan, COUNT(*) as jumlah
    FROM penyewaan
    GROUP BY DATE_FORMAT(tanggal_mulai, '%Y-%m')
    ORDER BY bulan ASC
");
$grafik = [];
while ($row = mysqli_fetch_assoc($resGrafik)) {
  $grafik[] = $row;
}



// === 5. Motor yang sedang disewa ===
$resSedangDisewa = mysqli_query($conn, "
    SELECT m.merk, m.no_plat, u.nama AS penyewa, p.tanggal_mulai, p.tanggal_selesai
    FROM penyewaan p
    JOIN motor m ON p.motor_id = m.id
    JOIN users u ON p.penyewaan_id = u.id
    WHERE p.status='disewa'
");


// === 6. Semua motor ===
$resMotor = mysqli_query($conn, "SELECT * FROM motor ORDER BY id DESC");



// === 8. Riwayat Penyewaan ===
$resRiwayat = mysqli_query($conn, "
    SELECT p.*, u.nama AS penyewa, m.merk, m.no_plat
    FROM penyewaan p
    JOIN users u ON p.penyewaan_id = u.id
    JOIN motor m ON p.motor_id = m.id
    ORDER BY p.id DESC
");
?>
<!DOCTYPE html>
<html>

<head>
  <title>Laporan Admin</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      margin: 20px;
    }

    h2 {
      margin-top: 40px;
    }

    table {
      border-collapse: collapse;
      width: 100%;
      margin-top: 10px;
    }

    table,
    th,
    td {
      border: 1px solid #ccc;
      padding: 8px;
    }

    th {
      background: #007bff;
      color: white;
    }

    .cards {
      display: flex;
      gap: 20px;
      margin-bottom: 20px;
    }

    .card {
      flex: 1;
      padding: 20px;
      border-radius: 10px;
      background: white;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>

<body>
  <h1>📊 Laporan Admin</h1>

  <div class="cards">
    <div class="card">
      <h3>Total Motor</h3>
      <p><?= $totalMotors ?></p>
    </div>
    <div class="card">
      <h3>Motor Disewa</h3>
      <p><?= $totalDisewa ?></p>
    </div>
    <div class="card">
      <h3>Pendapatan Pemilik</h3>
      <p>Rp<?= number_format($totalPemilik, 0, ',', '.') ?></p>
    </div>

    <div class="card">
      <h3>Pendapatan Admin</h3>
      <p>Rp<?= number_format($totalAdmin, 0, ',', '.') ?></p>
    </div>
  </div>

 

  <h2>Motor yang Sedang Disewa</h2>
<table>
  <tr>
    <th>Merk</th>
    <th>No Plat</th>
    <th>Penyewa</th>
    <th>Tgl Mulai</th>
    <th>Tgl Selesai</th>
  </tr>
  <?php while ($row = mysqli_fetch_assoc($resSedangDisewa)) { ?>
    <tr>
      <td><?= $row['merk'] ?></td>
      <td><?= $row['no_plat'] ?></td>
      <td><?= $row['penyewa'] ?></td>
      <td><?= $row['tanggal_mulai'] ?></td>
      <td><?= $row['tanggal_selesai'] ?></td>
    </tr>
  <?php } ?>
</table>


  <h2>Daftar Motor Terdaftar</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Merk</th>
      <th>No Plat</th>
      <th>Status</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($resMotor)) { ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['merk'] ?></td>
        <td><?= $row['no_plat'] ?></td>
        <td><?= $row['status'] ?></td>
      </tr>
    <?php } ?>
  </table>

  

  <h2>Riwayat Penyewaan</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Penyewa</th>
      <th>Motor</th>
      <th>Plat</th>
      <th>Tgl Mulai</th>
      <th>Tgl Selesai</th>
      <th>Status</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($resRiwayat)) { ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['penyewa'] ?></td>
        <td><?= $row['merk'] ?></td>
        <td><?= $row['no_plat'] ?></td>
        <td><?= $row['tanggal_mulai'] ?></td>
        <td><?= $row['tanggal_selesai'] ?></td>
        <td><?= $row['status'] ?></td>
      </tr>
    <?php } ?>
  </table>

  <script>
    const ctx = document.getElementById('chartPenyewaan');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?= json_encode(array_column($grafik, 'bulan')) ?>,
        datasets: [{
          label: 'Jumlah Penyewaan',
          data: <?= json_encode(array_column($grafik, 'jumlah')) ?>,
          backgroundColor: 'rgba(54, 162, 235, 0.6)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  </script>
</body>

</html>