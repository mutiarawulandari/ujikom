<?php
include '../../config.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $no_tlpn  = mysqli_real_escape_string($conn, $_POST['no_tlpn']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (nama,email,password,no_tlpn,role) 
            VALUES ('$nama','$email','$password','$no_tlpn','$role')";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<h2>Tambah User</h2>
<form method="post">
    <input type="text" name="nama" placeholder="Nama" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="text" name="no_tlpn" placeholder="No Telp"><br><br>
    <select name="role" required>
        <option value="admin">Admin</option>
        <option value="pemilik">Pemilik</option>
        <option value="penyewa">Penyewa</option>
    </select><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Simpan</button>
</form>
<a href="index.php">Kembali</a>
