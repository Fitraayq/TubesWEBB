<?php
include "../../koneksi.php";

$id     = $_POST['id'];
$status = $_POST['status'];

mysqli_query(
    $koneksi,
    "UPDATE booking SET status='$status' WHERE id='$id'"
);

// WARNA BADGE
$warna = [
    'pending'  => 'badge bg-warning',
    'diterima' => 'badge bg-success',
    'selesai'  => 'badge bg-primary',
    'batal'    => 'badge bg-danger'
];

// Kembalikan HTML badge terbaru
echo "<span class='" . $warna[$status] . "'>$status</span>";
?>