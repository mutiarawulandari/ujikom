<?php
session_start();
if ($_SESSION['role'] != 'pemilik') { 
    header("Location: ../login.php"); 
    exit; 
}
include '../../config.php';

$pemilik_id = $_SESSION['user_id'];

// Hitung total bagi hasil untuk pemilik ini
$sql = "
    SELECT SUM(bh.bagi_hasil_pemilik) AS total
    FROM bagi_hasil bh
    INNER JOIN penyewaan p ON bh.penyewaan_id = p.id
    INNER JOIN motor m ON p.motor_id = m.id
    WHERE m.pemilik_id = '$pemilik_id'
";

$res = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($res);
$total = $data['total'] ?? 0;
?>
<h2>Total Pendapatan Anda</h2>
<p>Total Bagi Hasil: <b>Rp <?= number_format($total, 0, ',', '.') ?></b></p>
<a href="../dashboard.php">⬅ Kembali</a>
