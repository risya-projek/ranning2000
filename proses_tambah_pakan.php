<?php
include 'koneksi.php';

$nama_pakan = $_POST['nama_pakan'];
$jenis      = $_POST['jenis'];
$stok       = $_POST['stok'];
$expired    = $_POST['expired'];

mysqli_query($koneksi, "INSERT INTO pakan (nama_pakan, jenis, stok, expired)
VALUES ('$nama_pakan', '$jenis', '$stok', '$expired')");

header("Location:pakan.php");
exit();
?>
