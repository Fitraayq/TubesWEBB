<?php
include "../../koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_array(mysqli_query(
    $koneksi,
    "SELECT booking.*, users.nama, rumah_sakit.nama_rs 
     FROM booking
     INNER JOIN users ON users.id = booking.user_id
     INNER JOIN rumah_sakit ON rumah_sakit.id = booking.rs_id
     WHERE booking.id='$id'"
));
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Edit Status Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

    <div class="container">

        <h2>Edit Status Booking</h2>

        <div class="card p-4">

            <p><b>Nama User:</b> <?= $data['nama']; ?></p>
            <p><b>Rumah Sakit:</b> <?= $data['nama_rs']; ?></p>
            <p><b>Tanggal:</b> <?= $data['tanggal']; ?></p>
            <p><b>Jam:</b> <?= $data['jam']; ?></p>

            <form method="POST">

                <label class="fw-bold">Ubah Status</label>
                <select name="status" class="form-control mb-3">
                    <option <?= ($data['status'] == 'pending') ? 'selected' : ''; ?>>pending</option>
                    <option <?= ($data['status'] == 'diterima') ? 'selected' : ''; ?>>diterima</option>
                    <option <?= ($data['status'] == 'selesai') ? 'selected' : ''; ?>>selesai</option>
                    <option <?= ($data['status'] == 'batal') ? 'selected' : ''; ?>>batal</option>
                </select>

                <button type="submit" name="update" class="btn btn-danger">Update Status</button>

            </form>

        </div>

        <?php
        if (isset($_POST['update'])) {

            mysqli_query(
                $koneksi,
                "UPDATE booking SET status='$_POST[status]' WHERE id='$id'"
            );

            echo "<script>alert('Status berhasil diupdate!'); window.location='index.php';</script>";
        }
        ?>

    </div>
</body>

</html>