<!DOCTYPE html>
<html>
<head>
    <title>Tambah Penjualan</title>
</head>
<body>

<h2>Tambah Penjualan</h2>

<form action="proses_tambah_penjualan.php" method="POST">

    Tanggal:<br>
    <input type="date" name="tanggal" required><br><br>

    Jumlah (kg):<br>
    <input type="number" name="jumlah" required><br><br>

    Harga Total:<br>
    <input type="number" name="harga" required><br><br>

    Keterangan:<br>
    <input type="text" name="keterangan"><br><br>

    <button type="submit">Simpan</button>
    <a href="penjualan.php" style="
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
