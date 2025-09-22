<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../../config.php';

$result = mysqli_query($conn, "
    SELECT t.*, m.merk, m.no_plat
    FROM tarif_rental t
    JOIN motor m ON t.motor_id = m.id
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Tarif Rental</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f0f2f5; }
        .container { max-width: 900px; margin: 40px auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.15);}
        h2 { text-align:center; margin-bottom:20px; }
        .actions { margin-bottom:20px; text-align:center; }
        .actions a { padding:8px 14px; margin:3px; background:#007bff; color:#fff; text-decoration:none; border-radius:6px; }
        .actions a.back { background:#6c757d; }
        table { width:100%; border-collapse:collapse; }
        table th, table td { border:1px solid #ddd; padding:10px; text-align:center; }
        table th { background:#007bff; color:#fff; }
        table tr:nth-child(even) { background:#f9f9f9; }
    </style>
</head>
<body>
<div class="container">
    <h2>Manajemen Tarif Rental</h2>
    <div class="actions">
        <a href="create.php">+ Tambah Tarif</a>
        <a href="../dashboard.php" class="back">⬅ Kembali</a>
    </div>
    <table>
        <tr>
            <th>ID</th>
            <th>Motor</th>
            <th>No Plat</th>
            <th>Tarif Harian</th>
            <th>Tarif Mingguan</th>
            <th>Tarif Bulanan</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['merk']) ?></td>
            <td><?= htmlspecialchars($row['no_plat']) ?></td>
            <td>Rp <?= number_format($row['tarif_harian']) ?></td>
            <td>Rp <?= number_format($row['tarif_mingguan']) ?></td>
            <td>Rp <?= number_format($row['tarif_bulanan']) ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> | 
                <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus tarif ini?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
