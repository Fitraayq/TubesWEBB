<?php 
include "../../koneksi.php";
$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM stok_darah WHERE id='$id'");

echo "<script>alert('Stok berhasil dihapus!'); window.location='index.php';</script>";
?>
