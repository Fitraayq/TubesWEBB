<?php
include "../../koneksi.php";

$id      = $_POST['id'];
$rs_id   = $_POST['rs_id'];
$tanggal = $_POST['tanggal'];
$jam     = $_POST['jam'];

mysqli_query(
    $koneksi,
    "UPDATE booking SET 
        rs_id='$rs_id',
        tanggal='$tanggal',
        jam='$jam'
     WHERE id='$id'"
);

echo "<script>
alert('Data booking berhasil diperbarui!');
window.location='index.php';
</script>";

?>
