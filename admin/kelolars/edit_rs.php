<?php
include "../../koneksi.php";
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM rumah_sakit WHERE id='$id'"));
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Edit Rumah Sakit</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style1.css">
</head>

<body>

    <?php include "../sidebar.php"; ?>

    <div class="main p-4">

        <h2>Edit Rumah Sakit</h2>

        <form method="POST" class="card-custom p-4">
            <label>Nama Rumah Sakit</label>
            <input type="text" name="nama_rs" value="<?= $data['nama_rs']; ?>" class="form-control mb-3">

            <label>Alamat</label>
            <textarea name="alamat" class="form-control mb-3"><?= $data['alamat']; ?></textarea>

            <label>Kontak</label>
            <input type="text" name="kontak" value="<?= $data['kontak']; ?>" class="form-control mb-3">

            <label>Longitude</label>
            <input type="text" name="longitude" value="<?= $data['longitude']; ?>" class="form-control mb-3">

            <label>Latitude</label>
            <input type="text" name="latitude" value="<?= $data['latitude']; ?>" class="form-control mb-3">

            <button type="submit" name="update" class="btn-update">
                <i class="fa-solid fa-pen-to-square"></i> Update Data
            </button>

        </form>

    </div>

    <?php
    if (isset($_POST['update'])) {
        mysqli_query($koneksi, "UPDATE rumah_sakit SET 
        nama_rs='$_POST[nama_rs]',
        alamat='$_POST[alamat]',
        kontak='$_POST[kontak]',
        longitude='$_POST[longitude]',
        latitude='$_POST[latitude]'
        WHERE id='$id'
    ");

        echo "<script>alert('Berhasil diupdate!'); window.location='rumahsakit.php';</script>";
    }
    ?>

</body>

</html>