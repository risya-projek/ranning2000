<?php 
include 'koneksi.php';
$result = mysqli_query($koneksi, "SELECT * FROM penjualan");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Data penjualan</title>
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

<h2>Data Penjualan</h2>

<a href="panen_penjualan.php" class="btn back">← Kembali</a>
<a href="tambah_penjualan.php" class="btn">+ Tambah Penjualan</a>

<table>
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Jumlah (kg)</th>
        <th>Harga Total</th>
        <th>Keterangan</th>
        <th>Aksi</th>
    </tr>

    <?php 
    $no = 1;
    while($row = mysqli_fetch_assoc($result)) {
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['tanggal']; ?></td>
        <td><?= $row['jumlah']; ?></td>
        <td><?= $row['harga']; ?></td>
        <td><?= $row['keterangan']; ?></td>
        <td>
            <a class="aksi-btn edit" href="edit_penjualan.php?id=<?= $row['id_jual']; ?>">Edit</a>
         <a class="aksi-btn hapus" href="hapus_penjualan.php?id=<?= $row['id_jual']; ?>" onclick="return confirm('Hapus penjualan?')">Hapus</a>
    </tr>
    <?php } ?>
</table>

</body>
</html>
