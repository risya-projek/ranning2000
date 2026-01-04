<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kolam</title>
</head>
<body>

<h2>Tambah Kolam</h2>

<form action="proses_tambah_kolam.php" method="POST">

    <label>Nama Kolam:</label><br>
    <input type="text" name="nama_kolam" required><br><br>

    <label>Lokasi Kolam:</label><br>
    <input type="text" name="lokasi" required><br><br>

    <label>Ukuran Kolam (m²):</label><br>
    <input type="text" name="ukuran" required><br><br>

    <label>Kondisi Kolam:</label><br>
    <input type="text" name="kondisi" required><br><br>

    <button type="submit">Simpan</button>
    <a href="kolam.php" style="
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
