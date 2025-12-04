<?php
include "../../koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM users WHERE id='$id'"));
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Edit Pengguna</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style1.css">
</head>

<body>

    <?php include "../sidebar.php"; ?>

    <div class="main p-4">

        <h2>Edit Pengguna</h2>

        <form method="POST" class="card p-4 shadow">

            <label>Nama</label>
            <input type="text" name="nama" value="<?= $data['nama']; ?>" class="form-control mb-3">

            <label>Username</label>
            <input type="text" name="username" value="<?= $data['username']; ?>" class="form-control mb-3">

            <label>Golongan Darah</label>
            <select name="goldarah" class="form-control mb-3">
                <?php
                $gol = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                foreach ($gol as $g) {
                    $s = ($data['goldarah'] == $g) ? "selected" : "";
                    echo "<option $s>$g</option>";
                }
                ?>
            </select>

            <label>No HP</label>
            <input type="text" name="no_hp" value="<?= $data['no_hp']; ?>" class="form-control mb-3">

            <label>Alamat</label>
            <textarea name="alamat" class="form-control mb-3"><?= $data['alamat']; ?></textarea>

            <button type="submit" name="update" class="btn btn-danger">Update</button>

        </form>

    </div>

    <?php
    if (isset($_POST['update'])) {
        mysqli_query(
            $koneksi,
            "UPDATE users SET 
        nama='$_POST[nama]',
        username='$_POST[username]',
        goldarah='$_POST[goldarah]',
        no_hp='$_POST[no_hp]',
        alamat='$_POST[alamat]'
     WHERE id='$id'"
        );

        echo "<script>alert('User berhasil diupdate!'); window.location='index.php';</script>";
    }
    ?>

</body>

</html>