<?php
// renter/penyewaan/history.php
include '../../config.php';

// pastikan session dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// proteksi: pastikan akun adalah penyewa
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'penyewa') {
    header("Location: ../../login.php");
    exit;
}

$penyewa_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
if ($penyewa_id <= 0) {
    header("Location: ../../login.php");
    exit;
}

// ambil riwayat penyewaan dengan prepared statement
$sql = "SELECT p.*, m.merk, m.no_plat 
        FROM penyewaan p
        JOIN motor m ON p.motor_id = m.id
        WHERE p.penyewaan_id = ?
        ORDER BY p.id DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $penyewa_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Riwayat Penyewaan</title></head>
<body>
    <h2>Riwayat Penyewaan</h2>
    <a href="index.php">⬅ Kembali ke Daftar Motor</a><br><br>

    <?php
    // tampilkan pesan sementara (jika ada)
    if (isset($_SESSION['msg'])) {
        echo "<div style='color:green;'><strong>" . htmlspecialchars($_SESSION['msg']) . "</strong></div><br>";
        unset($_SESSION['msg']);
    }
    ?>

    <?php if (empty($rows)) : ?>
        <p>Belum ada riwayat penyewaan.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Motor</th>
                <th>No Plat</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Paket</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['merk']) ?></td>
                <td><?= htmlspecialchars($row['no_plat']) ?></td>
                <td><?= htmlspecialchars($row['tanggal_mulai']) ?></td>
                <td><?= htmlspecialchars($row['tanggal_selesai']) ?></td>
                <td><?= htmlspecialchars(ucfirst($row['tipe_durasi'])) ?></td>
                <td>Rp <?= number_format($row['harga']) ?></td>
                <td><?= htmlspecialchars(ucfirst($row['status'])) ?></td>
                <td>
                    <?php if ($row['status'] === 'pending'): ?>
                        <a href="bayar.php?id=<?= $row['id'] ?>">💳 Bayar</a>
                        &nbsp;|&nbsp;
                        <a href="cancel.php?id=<?= $row['id'] ?>" onclick="return confirm('Batalkan pesanan ini?')">✖ Batalkan</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
