<?php
include "koneksi.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM kolam WHERE id_kolam=$id");
header("Location: kolam.php");
?>
