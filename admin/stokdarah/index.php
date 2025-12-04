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
    <title>Kelola Stok Darah | Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

    <?php include "../sidebar.php"; ?>

    <div class="main">

        <div class="header">
            <h1>Kelola Stok Darah</h1>
            <a href="tambah.php" class="btn btn-danger">+ Tambah Stok</a>
        </div>

        <div class="card p-3 shadow" style="background:#fff;">

            <table class="table table-bordered table-striped">
                <thead class="table-danger">
                    <tr>
                        <th>No</th>
                        <th>Rumah Sakit</th>
                        <th>Golongan Darah</th>
                        <th>Jumlah Stok</th>
                        <th>Update Terakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;
                    $query = mysqli_query(
                        $koneksi,
                        "SELECT stok_darah.*, rumah_sakit.nama_rs 
                    FROM stok_darah 
                    INNER JOIN rumah_sakit ON rumah_sakit.id = stok_darah.rs_id
                    ORDER BY stok_darah.id DESC"
                    );

                    while ($d = mysqli_fetch_array($query)) {

                        // Warna indikator stok
                        $warna = "background:#b0ffb3"; // default aman
                        if ($d['jumlah'] <= 5) $warna = "background:#ffb3b3";     // kritis
                        else if ($d['jumlah'] <= 10) $warna = "background:#fff0ac"; // menurun
                    ?>

                        <tr style="<?= $warna; ?>">
                            <td><?= $no++; ?></td>
                            <td><?= $d['nama_rs']; ?></td>
                            <td><?= $d['goldarah']; ?></td>
                            <td><?= $d['jumlah']; ?></td>
                            <td><?= $d['tanggal_update']; ?></td>
                            <td>
                                <a href="edit.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="hapus.php?id=<?= $d['id']; ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus stok ini?')">Hapus</a>
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>
            </table>

        </div>

    </div>

</body>

</html>