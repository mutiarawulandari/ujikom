<?php
// koneksi
include '../../config.php';

// pastikan session dimulai (jika kamu selalu include check_owner.php yang sudah ada session_start(), ini tetap aman)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Ambil user id dari session, paksa jadi integer untuk mencegah SQL error/injection
$pemilik_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

if ($pemilik_id <= 0) {
    // session user_id belum ada / invalid
    echo "<p><strong>Error:</strong> Anda belum login sebagai pemilik. Silakan <a href='../../login.php'>login</a> ulang.</p>";
    exit;
}

// Jalankan query dengan pemilik_id yang sudah tervalidasi
$sql = "SELECT * FROM motor WHERE pemilik_id = $pemilik_id";
$result = mysqli_query($conn, $sql);

// jika query gagal, tampilkan pesan error yang jelas
if (!$result) {
    die("Query error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Motor - Pemilik</title>
</head>
<body>
    <h2>Daftar Motor</h2>
    <a href="../dashboard.php">⬅ Kembali ke Dashboard</a> |
    <a href="create.php">+ Tambah Motor</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Merk</th>
            <th>Tipe CC</th>
            <th>No. Plat</th>
            <th>Status</th>
            <th>Photo</th>
            <th>Dokumen</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['merk']) ?></td>
            <td><?= htmlspecialchars($row['tipe_cc']) ?></td>
            <td><?= htmlspecialchars($row['no_plat']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td>
                <?= $row['photo'] ? "<img src='../../uploads/".htmlspecialchars($row['photo'])."' width='80' alt='photo'>" : "-" ?>
            </td>
            <td>
                <?= $row['dokumen_kepemilikan'] ? "<a href='../../uploads/".htmlspecialchars($row['dokumen_kepemilikan'])."' target='_blank'>Lihat</a>" : "-" ?>
            </td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus motor ini?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
