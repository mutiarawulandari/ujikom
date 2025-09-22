<?php
include '../../config.php';


$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $no_tlpn = mysqli_real_escape_string($conn, $_POST['no_tlpn']);
    $role    = mysqli_real_escape_string($conn, $_POST['role']);

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE users SET nama='$nama', email='$email', no_tlpn='$no_tlpn', role='$role', password='$password' WHERE id=$id";
    } else {
        $sql = "UPDATE users SET nama='$nama', email='$email', no_tlpn='$no_tlpn', role='$role' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<h2>Edit User</h2>
<form method="post">
    <input type="text" name="nama" value="<?= $user['nama'] ?>" required><br><br>
    <input type="email" name="email" value="<?= $user['email'] ?>" required><br><br>
    <input type="text" name="no_tlpn" value="<?= $user['no_tlpn'] ?>"><br><br>
    <select name="role" required>
        <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
        <option value="pemilik" <?= $user['role']=='pemilik'?'selected':'' ?>>Pemilik</option>
        <option value="penyewa" <?= $user['role']=='penyewa'?'selected':'' ?>>Penyewa</option>
    </select><br><br>
    <input type="password" name="password" placeholder="Kosongkan jika tidak ganti password"><br><br>
    <button type="submit">Update</button>
</form>
<a href="index.php">Kembali</a>
