<?php 
include 'koneksi.php';
$result = mysqli_query($koneksi, "SELECT * FROM pakan");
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
      margin-right: 8px;
    }
    .btn:hover {
      opacity: 0.9;
    }
    .aksi-btn {
      padding: 5px 10px;
      border-radius: 4px;
      color: white;
      text-decoration: none;
      font-size: 13px;
    }
    .edit {
      background: #f39c12;
    }
    .hapus {
      background: #e74c3c;
    }
  </style>
</head>
<body>

<h2>Data Pakan</h2>

<a href="dashboard_admin.php" class="btn back">← Kembali</a>
<a href="tambah_pakan.php" class="btn">+ Tambah Pakan</a>

<table>
  <tr>
    <th>No</th>
    <th>Nama Pakan</th>
    <th>Jenis</th>
    <th>Stok (kg)</th>
    <th>Expired</th>
    <th>Aksi</th>
  </tr>

  <?php 
  $no = 1;
  while($row = mysqli_fetch_assoc($result)) {
  ?>
  <tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_pakan']; ?></td>
    <td><?= $row['jenis']; ?></td>
    <td><?= $row['stok']; ?></td>
    <td><?= $row['expired']; ?></td>
    <td>
      <a class="aksi-btn edit" href="edit_pakan.php?id=<?= $row['id']; ?>">Edit</a>
      <a class="aksi-btn hapus" href="hapus_pakan.php?id=<?= $row['id']; ?>" onclick="return confirm('Hapus pakan?')">Hapus</a>
    </td>
  </tr>
  <?php } ?>
</table>

</body>
</html>
