<?php
session_start();
if ($_SESSION['role'] != 'pemilik') { header("Location: ../login.php"); exit; }
include '../../config.php';
$pemilik_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "
    SELECT m.merk, m.no_plat, u.nama AS penyewa, p.tanggal_mulai, p.tanggal_selesai, p.status
    FROM penyewaan p
    JOIN motor m ON p.motor_id = m.id
    JOIN users u ON p.penyewa_id = u.id
    WHERE m.pemilik_id = '$pemilik_id'
    ORDER BY p.id DESC
");
?>
<h2>Daftar Motor Anda yang Disewa</h2>
<table border="1" cellpadding="8">
    <tr>
        <th>Merk</th>
        <th>No Plat</th>
        <th>Penyewa</th>
        <th>Tgl Mulai</th>
        <th>Tgl Selesai</th>
        <th>Status</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['merk'] ?></td>
        <td><?= $row['no_plat'] ?></td>
        <td><?= $row['penyewa'] ?></td>
        <td><?= $row['tanggal_mulai'] ?></td>
        <td><?= $row['tanggal_selesai'] ?></td>
        <td><?= $row['status'] ?></td>
    </tr>
    <?php } ?>
</table>
<a href="../dashboard.php">⬅ Kembali</a>
