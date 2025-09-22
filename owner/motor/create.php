<?php
// owner/motor/create.php

// koneksi
include '../../config.php';

// pastikan session dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// proteksi: include check_owner jika ada (pastikan path benar)
if (file_exists(__DIR__ . '/../check_owner.php')) {
    include __DIR__ . '/../check_owner.php';
}

// ambil pemilik_id dari session dan validasi
$pemilik_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
if ($pemilik_id <= 0) {
    echo "<p><strong>Error:</strong> Anda belum login sebagai pemilik. Silakan <a href='../../login.php'>login</a> dulu.</p>";
    exit;
}

// pastikan user dengan id ini ada di tabel users (untuk menghindari foreign key error)
$checkUser = mysqli_query($conn, "SELECT id FROM users WHERE id = $pemilik_id LIMIT 1");
if (!$checkUser || mysqli_num_rows($checkUser) == 0) {
    echo "<p><strong>Error:</strong> Data pemilik tidak ditemukan di database. Hubungi admin.</p>";
    exit;
}

// direktori upload (absolute path)
$uploadDir = __DIR__ . '/../../uploads/';
if (!is_dir($uploadDir)) {
    // coba buat folder uploads jika belum ada
    if (!mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        die("Gagal membuat folder upload. Pastikan permission folder web server memungkinkan membuat folder.");
    }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $merk = mysqli_real_escape_string($conn, $_POST['merk'] ?? '');
    $tipe_cc = mysqli_real_escape_string($conn, $_POST['tipe_cc'] ?? '');
    $no_plat = mysqli_real_escape_string($conn, $_POST['no_plat'] ?? '');

    // handling file photo
    $photoFile = "";
    if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $origName = basename($_FILES['photo']['name']);
        $safeName = uniqid() . '_' . preg_replace('/[^A-Za-z0-9\-\_\.]/', '_', $origName);
        $dest = $uploadDir . $safeName;
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) {
            $errors[] = "Gagal upload foto.";
        } else {
            $photoFile = $safeName;
        }
    }

    // handling file dokumen
    $dokumenFile = "";
    if (!empty($_FILES['dokumen']['name']) && $_FILES['dokumen']['error'] === UPLOAD_ERR_OK) {
        $origDoc = basename($_FILES['dokumen']['name']);
        $safeDoc = uniqid() . '_' . preg_replace('/[^A-Za-z0-9\-\_\.]/', '_', $origDoc);
        $destDoc = $uploadDir . $safeDoc;
        if (!move_uploaded_file($_FILES['dokumen']['tmp_name'], $destDoc)) {
            $errors[] = "Gagal upload dokumen.";
        } else {
            $dokumenFile = $safeDoc;
        }
    }

    // jika tidak ada error upload, insert ke DB (prepared statement)
    if (empty($errors)) {
        $sql = "INSERT INTO motor (pemilik_id, merk, tipe_cc, no_plat, photo, dokumen_kepemilikan)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "isssss", $pemilik_id, $merk, $tipe_cc, $no_plat, $photoFile, $dokumenFile);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: index.php");
                exit;
            } else {
                // jika gagal, tampilkan error (mis. foreign key)
                $dbErr = mysqli_error($conn);
                mysqli_stmt_close($stmt);
                $errors[] = "Database error: " . htmlspecialchars($dbErr);
            }
        } else {
            $errors[] = "Gagal siapkan query: " . htmlspecialchars(mysqli_error($conn));
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tambah Motor</title>
</head>
<body>
    <h2>Tambah Motor</h2>
    <a href="index.php">Kembali</a><br><br>

    <?php if (!empty($errors)): ?>
        <div style="color: red;">
            <?php foreach ($errors as $e) echo "<p>" . $e . "</p>"; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <label>Merk:</label><br>
        <input type="text" name="merk" required><br><br>

        <label>Tipe CC:</label><br>
        <select name="tipe_cc" required>
            <option value="100">100 cc</option>
            <option value="125">125 cc</option>
            <option value="150">150 cc</option>
        </select><br><br>

        <label>No Plat:</label><br>
        <input type="text" name="no_plat" required><br><br>

        <label>Foto:</label><br>
        <input type="file" name="photo" accept="image/*"><br><br>

        <label>Dokumen Kepemilikan (PDF/JPG):</label><br>
        <input type="file" name="dokumen" accept=".pdf,image/*"><br><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
