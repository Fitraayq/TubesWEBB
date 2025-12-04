<?php
include "../../koneksi.php";

$id = $_GET['id'];

// DATA BOOKING
$data = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT * FROM booking WHERE id='$id'"
));

// DATA RS
$rs = mysqli_query($koneksi, "SELECT * FROM rumah_sakit ORDER BY nama_rs ASC");
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Edit Data Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

    <div class="container">

        <h2>Edit Data Booking</h2>

        <div class="card p-4">

            <form method="POST" action="edit_data_process.php">

                <input type="hidden" name="id" value="<?= $data['id']; ?>">

                <label class="fw-bold">Rumah Sakit</label>
                <select name="rs_id" class="form-control mb-3" required>
                    <?php while ($r = mysqli_fetch_assoc($rs)) { ?>
                        <option value="<?= $r['id']; ?>" <?= ($r['id'] == $data['rs_id']) ? 'selected' : ''; ?>>
                            <?= $r['nama_rs']; ?>
                        </option>
                    <?php } ?>
                </select>

                <label class="fw-bold">Tanggal</label>
                <input type="date" name="tanggal" class="form-control mb-3" value="<?= $data['tanggal']; ?>">

                <label class="fw-bold">Jam</label>
                <input type="time" name="jam" class="form-control mb-3" value="<?= $data['jam']; ?>">

                <button class="btn btn-primary">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>

            </form>

        </div>

    </div>

</body>

</html>