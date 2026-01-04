<!DOCTYPE html>
<html>
<head>
  <title>Tambah Ikan</title>
</head>
<body>

<h2>Tambah Ikan</h2>

<form action="proses_tambah_ikan.php" method="POST">
  <label>Nama Ikan:</label><br>
  <input type="text" name="nama_ikan" required><br><br>

  <label>Jenis:</label><br>
  <input type="text" name="jenis" required><br><br>

  <label>Jumlah:</label><br>
  <input type="number" name="jumlah" required><br><br>

  <label>Umur (bulan):</label><br>
  <input type="number" name="umur" required><br><br>

  <button type="submit">Simpan</button>
  
  <a href="ikan.php" style="
    display:inline-block;
    padding:6px 12px;
    background:#eee;
    border-radius:5px;
    border:1px solid #ccc;
    text-decoration:none;
    color:black;
    margin-bottom:15px;
">← Kembali</a>

</form>

</body>
</html>
