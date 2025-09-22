<?php
include '../../config.php';


$result = mysqli_query($conn, "SELECT * FROM users");
?>
<h2>Manajemen User</h2>
<a href="create.php">+ Tambah User</a> | 
<a href="../dashboard.php">Kembali ke Dashboard</a>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>No. Telp</th>
        <th>Role</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['no_tlpn'] ?></td>
        <td><?= $row['role'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> | 
            <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus user ini?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>
