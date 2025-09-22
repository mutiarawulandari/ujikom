<?php
session_start();
if ($_SESSION['role'] != 'penyewa') { header("Location: ../login.php"); exit; }
include '../../config.php';
$penyewa_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "
    SELECT t.id, t.jumlah, t.metode_pembayaran, t.status, t.tanggal, m.merk, m.no_plat
    FROM transaksi t
    JOIN penyewaan p ON t.penyewaan_id = p.id
    JOIN motor m ON p.motor_id = m.id
    WHERE p.penyewaan_id = '$penyewa_id'
    ORDER BY t.id DESC
");
?>
<h2>Riwayat Pembayaran Saya</h2>
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Motor</th>
        <th>Jumlah</th>
        <th>Metode</th>
        <th>Status</th>
        <th>Tanggal</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['merk']." (".$row['no_plat'].")" ?></td>
        <td>Rp <?= number_format($row['jumlah']) ?></td>
        <td><?= $row['metode_pembayaran'] ?></td>
        <td><?= $row['status'] ?></td>
        <td><?= $row['tanggal'] ?></td>
    </tr>
    <?php } ?>
</table>
<a href="../dashboard.php">⬅ Kembali</a>
