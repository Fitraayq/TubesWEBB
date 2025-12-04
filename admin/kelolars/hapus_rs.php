<?php 
include "../../koneksi.php";

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM rumah_sakit WHERE id='$id'");

echo "<script>alert('Data dihapus!'); window.location='rumahsakit.php';</script>";
?>
