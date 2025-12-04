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
    <title>Kelola Donor Dari Rumah | Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

    <?php include "../sidebar.php"; ?>

    <div class="main">

        <div class="header">
            <h1>Kelola Donor Dari Rumah</h1>
        </div>

        <div class="card p-3 shadow" style="background:#fff;">

            <table class="table table-bordered table-striped">
                <thead class="table-danger">
                    <tr>
                        <th>No</th>
                        <th>Nama User</th>
                        <th>Alamat Jemput</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Petugas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;
                    $query = mysqli_query(
                        $koneksi,
                        "SELECT donor_rumah.*, users.nama 
                 FROM donor_rumah 
                 INNER JOIN users ON users.id = donor_rumah.user_id
                 ORDER BY donor_rumah.id DESC"
                    );

                    $warna = [
                        'pending'   => 'bg-warning',
                        'diproses'  => 'bg-info',
                        'menuju'    => 'bg-primary',
                        'selesai'   => 'bg-success',
                        'ditolak'   => 'bg-danger'
                    ];

                    while ($d = mysqli_fetch_array($query)) {
                    ?>

                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $d['nama']; ?></td>
                            <td><?= $d['alamat_jemput']; ?></td>
                            <td><?= $d['tanggal']; ?></td>
                            <td><?= $d['jam']; ?></td>

                            <td>
                                <span class="badge <?= $warna[$d['status']] ?>">
                                    <?= $d['status']; ?>
                                </span>
                            </td>

                            <td><?= $d['petugas'] ? $d['petugas'] : '-'; ?></td>

                            <td>
                                <a href="detail.php?id=<?= $d['id']; ?>" class="btn btn-info btn-sm">Detail</a>
                                <a href="edit.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="hapus.php?id=<?= $d['id']; ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus pengajuan ini?')">Hapus</a>
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>
            </table>

        </div>

    </div>

</body>

</html>