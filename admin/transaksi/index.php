<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../../config.php';

$result = mysqli_query($conn, "
    SELECT t.*, u.nama AS penyewa, m.merk, m.no_plat, p.tanggal_mulai, p.tanggal_selesai
    FROM transaksi t
    JOIN penyewaan p ON t.penyewaan_id = p.id
    JOIN users u ON p.penyewaan_id = u.id
    JOIN motor m ON p.motor_id = m.id
    ORDER BY t.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f0f2f5; }
        .container { max-width: 1000px; margin:40px auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.15);}
        h2 { text-align:center; margin-bottom:20px; }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        table th, table td { border:1px solid #ddd; padding:10px; text-align:center; }
        table th { background:#007bff; color:#fff; }
        table tr:nth-child(even) { background:#f9f9f9; }
        .btn { padding:6px 12px; border-radius:6px; text-decoration:none; font-size:13px; }
        .edit { background:#ffc107; color:#000; }
        .delete { background:#dc3545; color:#fff; }
        .back { display:inline-block; margin-bottom:15px; padding:8px 14px; background:#6c757d; color:#fff; border-radius:6px; text-decoration:none; }
    </style>
</head>
<body>
<div class="container">
    <h2>Manajemen Transaksi</h2>
    <a href="../dashboard.php" class="back">⬅ Kembali ke Dashboard</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Penyewa</th>
            <th>Motor</th>
            <th>Periode</th>
            <th>Jumlah</th>
            <th>Metode</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['penyewa']) ?></td>
            <td><?= htmlspecialchars($row['merk'])." - ".$row['no_plat'] ?></td>
            <td><?= $row['tanggal_mulai']." s/d ".$row['tanggal_selesai'] ?></td>
            <td>Rp <?= number_format($row['jumlah']) ?></td>
            <td><?= htmlspecialchars($row['metode_pembayaran']) ?></td>
            <td><?= ucfirst($row['status']) ?></td>
            <td><?= $row['tanggal'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn edit">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn delete" onclick="return confirm('Yakin hapus transaksi ini?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
