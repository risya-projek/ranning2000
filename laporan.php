<?php
include 'koneksi.php';

// Query panen
$q_panen = mysqli_query($koneksi, "SELECT * FROM panen");

// Query penjualan
$q_penjualan = mysqli_query($koneksi, "SELECT * FROM penjualan");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Penjualan</title>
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
    .edit { background: #f1c40f; }
    .hapus { background: #e74c3c; }
  </style>
</head>
<body>
    <title>Laporan Panen & Penjualan</title>
    <a href="dashboard_admin.php" class="btn back">← Kembali</a>
</head>
<body>

<h2>Laporan Panen</h2>
<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Jumlah (kg)</th>
        <th>Keterangan</th>
    </tr>
    <?php 
    $no = 1;
    while ($row = mysqli_fetch_assoc($q_panen)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td><?= $row['jumlah']; ?></td>
            <td><?= $row['keterangan']; ?></td>
        </tr>
    <?php } ?>
</table>

<br><br>

<h2>Laporan Penjualan</h2>
<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Jumlah (kg)</th>
        <th>Harga Total</th>
        <th>Keterangan</th>
    </tr>
    <?php 
    $no = 1;
    while ($row = mysqli_fetch_assoc($q_penjualan)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td><?= $row['jumlah']; ?></td>
            <td><?= $row['harga']; ?></td>
            <td><?= $row['keterangan']; ?></td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
