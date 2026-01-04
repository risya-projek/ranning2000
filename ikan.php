<?php 
include 'koneksi.php';
$result = mysqli_query($koneksi, "SELECT * FROM ikan");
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

<h2>Data Ikan</h2>

<a href="dashboard_admin.php" class="btn back">← Kembali</a>
<a href="tambah_ikan.php" class="btn">+ Tambah ikan</a>

<table>
  <tr>
    <th>No</th>
    <th>Nama Ikan</th>
    <th>Jenis</th>
    <th>Jumlah</th>
    <th>Umur (bulan)</th>
    <th>Aksi</th>
  </tr>

  <?php 
  $no = 1;
  while($row = mysqli_fetch_assoc($result)) {
  ?>
  <tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_ikan']; ?></td>
    <td><?= $row['jenis']; ?></td>
    <td><?= $row['jumlah']; ?></td>
    <td><?= $row['umur']; ?></td>
    <td>
       <a class="aksi-btn edit" href="edit_ikan.php?id=<?= $row['id_ikan']; ?>">Edit</a>
      <a class="aksi-btn hapus" href="hapus_ikan.php?id=<?= $row['id_ikan']; ?>" onclick="return confirm('Hapus ikan?')">Hapus</a>
    </td>
  </tr>
  <?php } ?>
</table>

</body>
</html>
