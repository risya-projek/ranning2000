<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pakan</title>
</head>
<body>

<h2>Tambah Pakan</h2>

<form action="proses_tambah_pakan.php" method="POST">
    <label>Nama Pakan :</label><br>
    <input type="text" name="nama_pakan" required><br><br>

    <label>Jenis :</label><br>
    <input type="text" name="jenis" required><br><br>

    <label>Stok :</label><br>
    <input type="number" name="stok" required><br><br>

    <label>Expired :</label><br>
    <input type="date" name="expired" required><br><br>

    <button type="submit">Simpan</button>
    <a href="pakan.php" style="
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
