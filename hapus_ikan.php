<?php
include "koneksi.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM ikan WHERE id_ikan=$id");
header("Location: ikan.php");
?>
