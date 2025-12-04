<?php
include "../../koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query(
    $koneksi,
    "SELECT * FROM donor_rumah WHERE id='$id'"
));
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Edit Donor dari Rumah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style1.css">
</head>

<body>

    <?php include "../sidebar.php"; ?>

    <div class="main p-4">

        <h2>Edit Status & Petugas</h2>

        <form method="POST" class="card p-4">

            <label>Status</label>
            <select name="status" class="form-control mb-3" required>
                <option <?= $data['status'] == 'pending' ? 'selected' : ''; ?>>pending</option>
                <option <?= $data['status'] == 'diproses' ? 'selected' : ''; ?>>diproses</option>
                <option <?= $data['status'] == 'menuju' ? 'selected' : ''; ?>>menuju</option>
                <option <?= $data['status'] == 'selesai' ? 'selected' : ''; ?>>selesai</option>
                <option <?= $data['status'] == 'ditolak' ? 'selected' : ''; ?>>ditolak</option>
            </select>

            <label>Nama Petugas</label>
            <input type="text" name="petugas" class="form-control mb-4" value="<?= $data['petugas']; ?>">

            <button type="submit" name="update" class="btn btn-danger">Update</button>
        </form>

    </div>

    <?php
    if (isset($_POST['update'])) {
        mysqli_query(
            $koneksi,
            "UPDATE donor_rumah SET 
        status='$_POST[status]',
        petugas='$_POST[petugas]'
     WHERE id='$id'"
        );

        echo "<script>alert('Berhasil diupdate!'); window.location='index.php';</script>";
    }
    ?>

</body>

</html>