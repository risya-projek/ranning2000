<?php
include 'koneksi.php';
$result = mysqli_query($koneksi, "SELECT * FROM penjualan");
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

<h2>Data Penjualan</h2>

<a href="dashboard_user.php" style="text-decoration:none;">← Kembali</a>

<table>
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Jumlah (kg)</th>
        <th>Harga Total</th>
        <th>Keterangan</th>
    </tr>

    <?php 
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
    ?>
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
