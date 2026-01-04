<?php
include 'koneksi.php';
$r = mysqli_query($koneksi, "SELECT * FROM ikan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Ikan</title>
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
      margin-right: 8px;
    }
    .btn:hover {
      opacity: 0.9;
    }
    </style>
</head>
<body>
    
<h2>Data Ikan</h2>
<a href="dashboard_user.php">← Kembali</a>
<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama_Ikan</th>
    <th>Jenis</th>
    <th>Jumlah</th>
    <th>Umur</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($r)) { ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nama_ikan']; ?></td>
    <td><?= $d['jenis']; ?></td>
    <td><?= $d['jumlah']; ?></td>
    <td><?= $d['umur']; ?></td>
</tr>
<?php } ?>
</table>
