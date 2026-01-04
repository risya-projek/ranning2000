<!DOCTYPE html>
<html>
<head>
    <title>Tambah Panen</title>
</head>
<body>

<h2>Tambah Panen</h2>

<form action="proses_tambah_panen.php" method="POST">

    Tanggal:<br>
    <input type="date" name="tanggal" required><br><br>

    Jumlah (kg):<br>
    <input type="number" name="jumlah" required><br><br>

    Keterangan:<br>
    <input type="text" name="keterangan"><br><br>

    <button type="submit">Simpan</button>
    <a href="panen.php" style="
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
