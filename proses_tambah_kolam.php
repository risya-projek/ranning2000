<?php
include 'koneksi.php';

$nama_kolam = $_POST['nama_kolam'];
$lokasi     = $_POST['lokasi'];
$ukuran     = $_POST['ukuran'];
$kondisi    = $_POST['kondisi'];

$sql = "INSERT INTO kolam (nama_kolam, lokasi, ukuran, kondisi) 
        VALUES ('$nama_kolam', '$lokasi', '$ukuran', '$kondisi')";

if (mysqli_query($koneksi, $sql)) {
    echo "<script>
            alert('Kolam berhasil ditambahkan!');
            window.location='kolam.php';
          </script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
