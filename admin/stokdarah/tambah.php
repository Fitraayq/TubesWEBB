<?php include "../../koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Stok Darah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style1.css">

</head>

<body>

    <?php include "../sidebar.php"; ?>

    <div class="main p-4">

        <h2>Tambah Stok Darah</h2>

        <form method="POST" class="card p-4 shadow">

            <label class="fw-bold">Rumah Sakit</label>
            <select name="rs_id" class="form-control mb-3">
                <?php
                $rs = mysqli_query($koneksi, "SELECT * FROM rumah_sakit");
                while ($r = mysqli_fetch_array($rs)) {
                    echo "<option value='$r[id]'>$r[nama_rs]</option>";
                }
                ?>
            </select>

            <label class="fw-bold">Golongan Darah</label>
            <select name="goldarah" class="form-control mb-3">
                <option>A+</option>
                <option>A-</option>
                <option>B+</option>
                <option>B-</option>
                <option>AB+</option>
                <option>AB-</option>
                <option>O+</option>
                <option>O-</option>
            </select>

            <label class="fw-bold">Jumlah Stok</label>
            <input type="number" name="jumlah" class="form-control mb-3" required>

            <button type="submit" name="simpan" class="btn btn-danger">Simpan</button>
        </form>

    </div>

    <?php
    if (isset($_POST['simpan'])) {
        mysqli_query($koneksi, "
    INSERT INTO stok_darah (rs_id, goldarah, jumlah, tanggal_update) VALUES(
        '$_POST[rs_id]',
        '$_POST[goldarah]',
        '$_POST[jumlah]',
        NOW()
    )");

        echo "<script>alert('Stok berhasil ditambahkan!'); window.location='index.php';</script>";
    }
    ?>

</body>

</html>