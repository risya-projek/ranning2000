<?php 
include 'koneksi.php';
$result = mysqli_query($koneksi, "SELECT * FROM panen");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Data Panen</title>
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

<h2>Data Panen</h2>

<a href="dashboard_user.php" class="btn back">← Kembali</a>
<table>
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Jumlah (kg)</th>
        <th>Keterangan</th>
    </tr>

    <?php 
    $no = 1;
    while($row = mysqli_fetch_assoc($result)) {
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['tanggal']; ?></td>
        <td><?= $row['jumlah']; ?></td>
        <td><?= $row['keterangan']; ?></td>
        <td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
