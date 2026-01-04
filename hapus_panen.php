<?php
include "koneksi.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM panen WHERE id_panen=$id");
header("Location: panen.php");
?>
