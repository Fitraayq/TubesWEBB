<?php
include "../../koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM stok_darah WHERE id='$id'"));
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Edit Stok Darah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style1.css">
</head>

<body>

    <?php include "../sidebar.php"; ?>

    <div class="main p-4">

        <h2>Edit Stok Darah</h2>

        <form method="POST" class="card p-4 shadow">

            <label class="fw-bold">Jumlah Stok</label>
            <input type="number" name="jumlah" value="<?= $data['jumlah']; ?>"
                class="form-control mb-3" required>

            <button type="submit" name="update" class="btn btn-danger">Update</button>
        </form>

    </div>

    <?php
    if (isset($_POST['update'])) {
        mysqli_query($koneksi, "
        UPDATE stok_darah SET 
        jumlah='$_POST[jumlah]',
        tanggal_update=NOW()
        WHERE id='$id'
    ");

        echo "<script>alert('Berhasil diupdate!'); window.location='index.php';</script>";
    }
    ?>

</body>

</html>