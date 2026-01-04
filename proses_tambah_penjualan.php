<?php
include 'koneksi.php';

$tanggal = $_POST['tanggal'];
$jumlah  = $_POST['jumlah'];
$harga   = $_POST['harga'];
$ket     = $_POST['keterangan'];

mysqli_query($koneksi, 
    "INSERT INTO penjualan (tanggal, jumlah, harga, keterangan) 
    VALUES ('$tanggal', '$jumlah', '$harga', '$ket')");

header("Location: penjualan.php");
exit();
?>
