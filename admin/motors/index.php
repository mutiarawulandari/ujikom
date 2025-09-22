<?php
include '../../config.php';


$result = mysqli_query($conn, "
    SELECT m.*, u.nama AS pemilik 
    FROM motor m
    JOIN users u ON m.pemilik_id = u.id
");
?>
<h2>Daftar Semua Motor</h2>
<a href="../dashboard.php">⬅ Kembali ke Dashboard</a>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Pemilik</th>
        <th>Merk</th>
        <th>Tipe CC</th>
        <th>No Plat</th>
        <th>Status</th>
        <th>Photo</th>
        <th>Dokumen</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['pemilik'] ?></td>
        <td><?= $row['merk'] ?></td>
        <td><?= $row['tipe_cc'] ?></td>
        <td><?= $row['no_plat'] ?></td>
        <td><?= $row['status'] ?></td>
        <td><?= $row['photo'] ? "<img src='../../uploads/".$row['photo']."' width='80'>" : "-" ?></td>
        <td><?= $row['dokumen_kepemilikan'] ? "<a href='../../uploads/".$row['dokumen_kepemilikan']."' target='_blank'>Lihat</a>" : "-" ?></td>
        <td>
            <a href="verify.php?id=<?= $row['id'] ?>">Verifikasi / Set Tarif</a>
        </td>
    </tr>
    <?php } ?>
</table>
