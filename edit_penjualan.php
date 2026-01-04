<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM penjualan WHERE id_jual=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    mysqli_query($koneksi,
        "UPDATE penjualan SET 
            tanggal='$_POST[tanggal]',
            jumlah='$_POST[jumlah]',
            harga='$_POST[harga]',
            keterangan='$_POST[keterangan]',
        WHERE id_jual=$id"
    );

    header("Location: penjualan.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit penjualan</title>
</head>
<body>

<h2>Edit Data penjualan</h2>

<form method="POST">
    tanggal:<br>
    <input type="text" name="tanggal" value="<?= $row['tanggal']; ?>" required><br><br>

    Jumlah:<br>
    <input type="text" name="jumlah" value="<?= $row['jumlah']; ?>" required><br><br>

    harga:<br>
    <input type="number" name="harga" value="<?= $row['harga']; ?>" required><br><br>

    keterangan:<br>
    <input type="number" name="keteragan" value="<?= $row['keterangan']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
    <a href="penjualan.php">Batal</a>
</form>

</body>
</html>
