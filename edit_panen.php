<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM panen WHERE id_panen=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    mysqli_query($koneksi,
        "UPDATE panen SET 
            tanggal='$_POST[tanggal]',
            jumlah='$_POST[jumlah]',
            keterangan='$_POST[keterangan]',
        WHERE id_panen=$id"
    );

    header("Location: panen.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit panen</title>
</head>
<body>

<h2>Edit Data panen</h2>

<form method="POST">
    tanggal:<br>
    <input type="text" name="tanggal" value="<?= $row['tanggal']; ?>" required><br><br>

    Jumlah:<br>
    <input type="text" name="jumlah" value="<?= $row['jumlah']; ?>" required><br><br>

    keterangan:<br>
    <input type="number" name="keteragan" value="<?= $row['keterangan']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
    <a href="panen.php">Batal</a>
</form>

</body>
</html>
