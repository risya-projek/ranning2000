<?php
include 'koneksi.php';
$r = mysqli_query($koneksi, "SELECT * FROM pakan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pakan</title>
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
<h2>Data Pakan</h2>
<a href="dashboard_user.php">← Kembali</a>
<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama Pakan</th>
    <th>Jenis</th>
    <th>Stok (kg)</th>
    <th>Expired</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($r)) { ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nama_pakan']; ?></td>
    <td><?= $d['jenis']; ?></td>
    <td><?= $d['stok']; ?></td>
    <td><?= $d['expired']; ?></td>
</tr>
<?php } ?>
</table>
