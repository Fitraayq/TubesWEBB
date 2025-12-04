<?php
include "../../koneksi.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM users WHERE id='$id'");

echo "<script>alert('User dihapus!'); window.location='index.php';</script>";
?>
