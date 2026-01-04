<?php
include 'koneksi.php';

$nama  = $_POST['nama_ikan'];
$jenis = $_POST['jenis'];
$jumlah = $_POST['jumlah'];
$umur = $_POST['umur'];

mysqli_query($koneksi, "INSERT INTO ikan (nama_ikan, jenis, jumlah, umur) 
VALUES ('$nama', '$jenis', '$jumlah', '$umur')");

header("Location: ikan.php");
exit();
?>
