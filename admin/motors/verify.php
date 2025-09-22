<?php
include '../../config.php';


$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM motor WHERE id=$id");
$motor = mysqli_fetch_assoc($result);

// Ambil tarif rental jika sudah ada
$tarif = mysqli_query($conn, "SELECT * FROM tarif_rental WHERE motor_id=$id");
$tarif = mysqli_fetch_assoc($tarif);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];
    $harian = $_POST['tarif_harian'];
    $mingguan = $_POST['tarif_mingguan'];
    $bulanan = $_POST['tarif_bulanan'];

    // Update status motor
    mysqli_query($conn, "UPDATE motor SET status='$status' WHERE id=$id");

    // Insert/update tarif rental
    if ($tarif) {
        $sql = "UPDATE tarif_rental SET tarif_harian='$harian', tarif_mingguan='$mingguan', tarif_bulanan='$bulanan' WHERE motor_id=$id";
    } else {
        $sql = "INSERT INTO tarif_rental (motor_id, tarif_harian, tarif_mingguan, tarif_bulanan) 
                VALUES ('$id','$harian','$mingguan','$bulanan')";
    }
    mysqli_query($conn, $sql);

    header("Location: index.php");
    exit;
}
?>
<h2>Verifikasi Motor</h2>
<p><b>Merk:</b> <?= $motor['merk'] ?> | <b>No Plat:</b> <?= $motor['no_plat'] ?></p>
<form method="post">
    <label>Status Motor:</label><br>
    <select name="status" required>
        <option value="tersedia" <?= $motor['status']=='tersedia'?'selected':'' ?>>Tersedia</option>
        <option value="disewa" <?= $motor['status']=='disewa'?'selected':'' ?>>Disewa</option>
        <option value="perawatan" <?= $motor['status']=='perawatan'?'selected':'' ?>>Perawatan</option>
    </select><br><br>

    <h3>Tarif Rental</h3>
    <input type="number" step="0.01" name="tarif_harian" placeholder="Tarif Harian" value="<?= $tarif['tarif_harian'] ?? '' ?>"><br><br>
    <input type="number" step="0.01" name="tarif_mingguan" placeholder="Tarif Mingguan" value="<?= $tarif['tarif_mingguan'] ?? '' ?>"><br><br>
    <input type="number" step="0.01" name="tarif_bulanan" placeholder="Tarif Bulanan" value="<?= $tarif['tarif_bulanan'] ?? '' ?>"><br><br>

    <button type="submit">Simpan</button>
</form>
<a href="index.php">Kembali</a>
