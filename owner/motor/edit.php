<?php
include '../../config.php';


$id = $_GET['id'];
$pemilik_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM motor WHERE id=$id AND pemilik_id=$pemilik_id");
$motor = mysqli_fetch_assoc($result);

if (!$motor) {
    die("Motor tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $merk    = mysqli_real_escape_string($conn, $_POST['merk']);
    $tipe_cc = $_POST['tipe_cc'];
    $no_plat = mysqli_real_escape_string($conn, $_POST['no_plat']);
    $status  = $_POST['status'];

    $photo = $motor['photo'];
    if (!empty($_FILES['photo']['name'])) {
        $photo = time() . "_" . $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], "../../uploads/" . $photo);
    }

    $dokumen = $motor['dokumen_kepemilikan'];
    if (!empty($_FILES['dokumen']['name'])) {
        $dokumen = time() . "_" . $_FILES['dokumen']['name'];
        move_uploaded_file($_FILES['dokumen']['tmp_name'], "../../uploads/" . $dokumen);
    }

    $sql = "UPDATE motor SET merk='$merk', tipe_cc='$tipe_cc', no_plat='$no_plat', 
            status='$status', photo='$photo', dokumen_kepemilikan='$dokumen'
            WHERE id=$id AND pemilik_id=$pemilik_id";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<h2>Edit Motor</h2>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="merk" value="<?= $motor['merk'] ?>" required><br><br>
    <select name="tipe_cc" required>
        <option value="100" <?= $motor['tipe_cc']=='100'?'selected':'' ?>>100 cc</option>
        <option value="125" <?= $motor['tipe_cc']=='125'?'selected':'' ?>>125 cc</option>
        <option value="150" <?= $motor['tipe_cc']=='150'?'selected':'' ?>>150 cc</option>
    </select><br><br>
    <input type="text" name="no_plat" value="<?= $motor['no_plat'] ?>" required><br><br>
    <select name="status">
        <option value="tersedia" <?= $motor['status']=='tersedia'?'selected':'' ?>>Tersedia</option>
        <option value="disewa" <?= $motor['status']=='disewa'?'selected':'' ?>>Disewa</option>
        <option value="perawatan" <?= $motor['status']=='perawatan'?'selected':'' ?>>Perawatan</option>
    </select><br><br>
    <label>Foto Sekarang:</label>
    <?= $motor['photo'] ? "<img src='../../uploads/".$motor['photo']."' width='80'>" : "-" ?><br>
    <input type="file" name="photo"><br><br>
    <label>Dokumen:</label>
    <?= $motor['dokumen_kepemilikan'] ? "<a href='../../uploads/".$motor['dokumen_kepemilikan']."' target='_blank'>Lihat</a>" : "-" ?><br>
    <input type="file" name="dokumen"><br><br>
    <button type="submit">Update</button>
</form>
<a href="index.php">Kembali</a>
