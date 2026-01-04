<?php
include 'koneksi.php';

$tanggal    = $_POST['tanggal'];
$jumlah     = $_POST['jumlah'];
$ket        = $_POST['keterangan'];

mysqli_query($koneksi, 
    "INSERT INTO panen (tanggal, jumlah, keterangan) 
     VALUES ('$tanggal', '$jumlah', '$ket')");

header("Location: panen.php");
exit();
?>
