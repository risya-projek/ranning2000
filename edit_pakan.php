<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM pakan WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    mysqli_query($koneksi,
        "UPDATE pakan SET 
            nama_pakan='$_POST[nama]',
            jenis='$_POST[jenis]',
            stok='$_POST[stok]',
            expired='$_POST[expired]'
        WHERE id=$id"
    );

    header("Location: pakan.php");
}
?>

<form method="POST">
    <h2>Edit pakan</h2>

    Nama pakan: <input name="nama" value="<?= $row['nama_pakan']; ?>"><br><br>
    jenis: <input name="jenis" value="<?= $row['jenis']; ?>"><br><br>
    stock: <input name="stok" value="<?= $row['stok']; ?>"><br><br>
    expired: <input name="expired" value="<?= $row['expired']; ?>"><br><br>

    <button name="update">Update</button>
</form>
