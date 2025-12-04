<?php include "../../koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Rumah Sakit</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style1.css">
</head>

<body>

    <?php include "../sidebar.php"; ?>

    <div class="main p-4">
        <h2>Tambah Rumah Sakit</h2>

        <form method="POST" class="mt-3 card-custom p-4">
            <label class="fw-bold">Nama RS</label>
            <input type="text" name="nama_rs" class="form-control mb-3" required>

            <label class="fw-bold">Alamat</label>
            <textarea name="alamat" class="form-control mb-3" required></textarea>

            <label class="fw-bold">Kontak</label>
            <input type="text" name="kontak" class="form-control mb-3">

            <label class="fw-bold">Longitude</label>
            <input type="text" name="longitude" class="form-control mb-3">

            <label class="fw-bold">Latitude</label>
            <input type="text" name="latitude" class="form-control mb-4">

            <!-- <button type="submit" name="simpan" class="btn-custom">Simpan</button> -->

            <button type="submit" name="simpan" class="btn-update">
                <i class="fa-solid fa-pen-to-square"></i> Simpan
            </button>
        </form>
    </div>

    <?php
    if (isset($_POST['simpan'])) {
        mysqli_query($koneksi, "INSERT INTO rumah_sakit 
(nama_rs, alamat, kontak, longitude, latitude, created_at) 
VALUES (
    '$_POST[nama_rs]',
    '$_POST[alamat]',
    '$_POST[kontak]',
    '$_POST[longitude]',
    '$_POST[latitude]',
    NOW()
)");


        echo "<script>alert('Data berhasil disimpan!'); window.location='rumahsakit.php';</script>";
    }
    ?>

</body>

</html>