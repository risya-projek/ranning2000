<?php
include 'koneksi.php';
$result = mysqli_query($koneksi, "SELECT * FROM kolam");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kolam</title>
    <style>
    table {
      border-collapse: collapse;
      width: 100%;
      margin-top: 20px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }
    th {
      background: #2c3e50;
      color: white;
    }
    .btn {
      padding: 6px 12px;
      background: #27ae60;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
    .btn:hover {
      background: #1e8449;
    }
    </style>
</head>
<body>
<h2>Data Kolam</h2>
<a href="dashboard_user.php">← Kembali</a>
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Kolam</th>
        <th>Lokasi</th>
        <th>Ukuran</th>
        <th>Kondisi</th>
    </tr>

    <?php $no=1; while($d=mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $d['nama_kolam']; ?></td>
        <td><?= $d['lokasi']; ?></td>
        <td><?= $d['ukuran']; ?></td>
        <td><?= $d['kondisi']; ?></td>
    </tr>
    <?php } ?>
</table>
