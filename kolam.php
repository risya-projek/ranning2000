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
    .aksi-btn {
      padding: 4px 8px;
      border-radius: 4px;
      color: white;
      text-decoration: none;
    }
    .edit { background: #f1c40f; }
    .hapus { background: #e74c3c; }
  </style>
</head>
<body>

<h2>Data Kolam</h2>

<a href="dashboard_admin.php" class="btn back">← Kembali</a>
<a href="tambah_kolam.php" class="btn">+ Tambah kolam</a>

<table>
  <tr>
    <th>No</th>
    <th>Nama Kolam</th>
    <th>Lokasi</th>
    <th>Ukuran</th>
    <th>Kondisi</th>
    <th>Aksi</th>
  </tr>

  <?php 
  $no = 1;
  while($row = mysqli_fetch_assoc($result)) {
  ?>
  <tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_kolam']; ?></td>
    <td><?= $row['lokasi']; ?></td>
    <td><?= $row['ukuran']; ?></td>
    <td><?= $row['kondisi']; ?></td>
    <td>
      <a class="aksi-btn edit" href="edit_kolam.php?id=<?= $row['id_kolam']; ?>">Edit</a>
      <a class="aksi-btn hapus" href="hapus_kolam.php?id=<?= $row['id_kolam']; ?>" onclick="return confirm('Hapus kolam?')">Hapus</a>
    </td>
  </tr>
  <?php } ?>

</table>

</body>
</html>
