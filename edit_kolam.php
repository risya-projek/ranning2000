<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM kolam WHERE id_kolam=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    mysqli_query($koneksi,
        "UPDATE kolam SET 
            nama_kolam='$_POST[nama]',
            lokasi='$_POST[lokasi]',
            ukuran='$_POST[ukuran]',
            kondisi='$_POST[kondisi]'
        WHERE id_kolam=$id"
    );

    header("Location: kolam.php");
}
?>

<form method="POST">
    <h2>Edit Kolam</h2>

    Nama Kolam: <input name="nama" value="<?= $row['nama_kolam']; ?>"><br><br>
    Lokasi: <input name="lokasi" value="<?= $row['lokasi']; ?>"><br><br>
    Ukuran: <input name="ukuran" value="<?= $row['ukuran']; ?>"><br><br>
    Kondisi: <input name="kondisi" value="<?= $row['kondisi']; ?>"><br><br>

    <button name="update">Update</button>
</form>
