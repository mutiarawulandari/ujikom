<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../../config.php';

$result = mysqli_query($conn, "
    SELECT p.*, u.nama AS penyewa, m.merk, m.no_plat, t.metode_pembayaran, t.status AS status_transaksi
    FROM penyewaan p
    JOIN users u ON p.penyewaan_id = u.id
    JOIN motor m ON p.motor_id = m.id
    LEFT JOIN transaksi t ON t.penyewaan_id = p.id
    ORDER BY p.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Manajemen Booking</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f0f2f5; }
    .container { max-width: 1100px; margin:40px auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.15);}
    h2 { text-align:center; margin-bottom:20px; }
    table { width:100%; border-collapse:collapse; margin-top:15px; }
    table th, table td { border:1px solid #ddd; padding:10px; text-align:center; }
    table th { background:#007bff; color:#fff; }
    table tr:nth-child(even) { background:#f9f9f9; }
    .btn { padding:6px 12px; border-radius:6px; text-decoration:none; font-size:13px; }
    .success { background:#28a745; color:#fff; }
    .primary { background:#007bff; color:#fff; }
    .edit { background:#ffc107; color:#000; }
    .delete { background:#dc3545; color:#fff; }
  </style>
</head>
<body>
<div class="container">
  <h2>Manajemen Booking</h2>

  <?php if(isset($_SESSION['success'])): ?>
    <div style="padding:10px; background:#d4edda; margin-bottom:15px;"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
  <?php elseif(isset($_SESSION['error'])): ?>
    <div style="padding:10px; background:#f8d7da; margin-bottom:15px;"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
  <?php endif; ?>

  <table>
    <tr>
      <th>ID</th>
      <th>Penyewa</th>
      <th>Motor</th>
      <th>No Plat</th>
      <th>Periode</th>
      <th>Harga</th>
      <th>Status</th>
      <th>Pembayaran</th>
      <th>Aksi</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['penyewa']) ?></td>
      <td><?= htmlspecialchars($row['merk']) ?></td>
      <td><?= htmlspecialchars($row['no_plat']) ?></td>
      <td><?= $row['tanggal_mulai'] ?> - <?= $row['tanggal_selesai'] ?></td>
      <td>Rp <?= number_format($row['harga']) ?></td>
      <td><?= ucfirst($row['status']) ?></td>
      <td>
        <?= $row['metode_pembayaran'] ? $row['metode_pembayaran'].' - '.$row['status_transaksi'] : 'Belum bayar' ?>
      </td>
      <td>
      <?php if($row['status'] == 'pending'): ?>
    <a href="confirm.php?id=<?= $row['id'] ?>" class="btn success">Konfirmasi</a>
<?php elseif($row['status'] == 'disewa'): ?>
    <a href="finish.php?id=<?= $row['id'] ?>" class="btn primary">Selesai</a>
<?php endif; ?>


      </td>
    </tr>
    <?php } ?>
  </table>
</div>
</body>
</html>
