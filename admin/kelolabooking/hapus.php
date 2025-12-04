<?php
include "../../koneksi.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM booking WHERE id='$id'");

echo "<script>alert('Booking dihapus!'); window.location='index.php';</script>";
?>
