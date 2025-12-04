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
    <title>Kelola Pengguna | Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

    <?php include "../sidebar.php"; ?>

    <div class="main">

        <div class="header">
            <h1>Kelola Pengguna</h1>
        </div>

        <div class="card p-3 shadow" style="background:#fff;">

            <table class="table table-bordered table-striped">
                <thead class="table-danger">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Gol. Darah</th>
                        <th>No HP</th>
                        <th>Alamat</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;
                    $user = mysqli_query($koneksi, "SELECT * FROM users ORDER BY id DESC");

                    while ($d = mysqli_fetch_array($user)) {
                    ?>

                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $d['nama']; ?></td>
                            <td><?= $d['email']; ?></td>
                            <td><?= $d['goldarah']; ?></td>
                            <td><?= $d['no_hp']; ?></td>
                            <td><?= $d['alamat']; ?></td>

                            <td>
                                <a href="edit.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

                                <a href="hapus.php?id=<?= $d['id']; ?>"
                                    onclick="return confirm('Hapus user ini?')"
                                    class="btn btn-danger btn-sm">Hapus</a>
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>
            </table>

        </div>

    </div>

</body>

</html>