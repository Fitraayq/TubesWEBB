<?php 
include "../../koneksi.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM donor_rumah WHERE id='$id'");

echo "<script>alert('Permintaan dihapus!'); window.location='index.php';</script>";
?>
