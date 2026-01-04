<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM ikan WHERE id_ikan=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    mysqli_query($koneksi,
        "UPDATE ikan SET 
            nama_ikan='$_POST[nama_ikan]',
            jenis='$_POST[jenis]',
            jumlah='$_POST[jumlah]',
            umur='$_POST[umur]'
        WHERE id_ikan=$id"
    );

    header("Location: ikan.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Ikan</title>
</head>
<body>

<h2>Edit Data Ikan</h2>

<form method="POST">
    Nama Ikan:<br>
    <input type="text" name="nama_ikan" value="<?= $row['nama_ikan']; ?>" required><br><br>

    Jenis:<br>
    <input type="text" name="jenis" value="<?= $row['jenis']; ?>" required><br><br>

    Jumlah:<br>
    <input type="number" name="jumlah" value="<?= $row['jumlah']; ?>" required><br><br>

    Umur (bulan):<br>
    <input type="number" name="umur" value="<?= $row['umur']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
    <a href="ikan.php">Batal</a>
</form>

</body>
</html>
