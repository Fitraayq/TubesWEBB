<?php
include "../../koneksi.php";
?>
<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>
            alert('Akses ditolak! Halaman ini khusus admin.');
            window.location = '../login.php';
          </script>";
    exit;
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Rumah Sakit | Admin</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style1.css">

</head>

<body>

    <?php include "../sidebar.php"; ?>

    <div class="main">
        <div class="header">
            <h1>Kelola Rumah Sakit</h1>
            <a href="tambah_rs.php" class="btn btn-danger">+ Tambah Rumah Sakit</a>
        </div>

        <div class="card p-3 shadow" style="background: #fff;">
            <table class="table table-bordered table-striped">
                <thead class="table-danger">
                    <tr>
                        <th>No</th>
                        <th>Nama RS</th>
                        <th>Alamat</th>
                        <th>Kontak</th>
                        <th>Longitude</th>
                        <th>Latitude</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT * FROM rumah_sakit ORDER BY id DESC");

                    while ($d = mysqli_fetch_array($data)) {
                    ?>

                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $d['nama_rs']; ?></td>
                            <td><?= $d['alamat']; ?></td>
                            <td><?= $d['kontak']; ?></td>
                            <td><?= $d['longitude']; ?></td>
                            <td><?= $d['latitude']; ?></td>
                            <td>
                                <a href="edit_rs.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="hapus_rs.php?id=<?= $d['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?');">Hapus</a>
                            </td>
                        </tr>

                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>