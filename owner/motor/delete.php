<?php
include '../../config.php';


$id = $_GET['id'];
$pemilik_id = $_SESSION['user_id'];

mysqli_query($conn, "DELETE FROM motor WHERE id=$id AND pemilik_id=$pemilik_id");
header("Location: index.php");
exit;
