<?php
include "../../koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query(
    $koneksi,
    "SELECT donor_rumah.*, users.nama, users.goldarah, users.no_hp 
 FROM donor_rumah 
 INNER JOIN users ON users.id = donor_rumah.user_id
 WHERE donor_rumah.id='$id'"
));
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Detail Donor Dari Rumah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style1.css">
</head>

<body>

    <?php include "../sidebar.php"; ?>

    <div class="main p-4">

        <h2>Detail Permintaan Donor dari Rumah</h2>

        <div class="card p-4">

            <p><b>Nama User:</b> <?= $data['nama']; ?></p>
            <p><b>Golongan Darah:</b> <?= $data['goldarah']; ?></p>
            <p><b>No. HP:</b> <?= $data['no_hp']; ?></p>
            <p><b>Alamat Jemput:</b> <?= $data['alamat_jemput']; ?></p>
            <p><b>Tanggal:</b> <?= $data['tanggal']; ?></p>
            <p><b>Jam:</b> <?= $data['jam']; ?></p>
            <p><b>Status:</b> <?= $data['status']; ?></p>
            <p><b>Petugas:</b> <?= $data['petugas'] ? $data['petugas'] : '-'; ?></p>

            <a href="edit.php?id=<?= $data['id']; ?>" class="btn btn-warning">Ubah Status</a>

        </div>

    </div>

</body>

</html>