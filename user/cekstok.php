<?php
session_start();

if (!isset($_SESSION['role'])) {
    echo "<script>
            alert('Silakan login terlebih dahulu.');
            window.location = 'login.php';
          </script>";
    exit;
}
?>

<?php
session_start();
include "../koneksi.php";

// Proteksi hanya user
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil rumah sakit
$rs = mysqli_query($koneksi, "SELECT * FROM rumah_sakit ORDER BY nama_rs ASC");

// Jika user memilih RS tertentu
$selected_rs = isset($_GET['rs']) ? $_GET['rs'] : "";
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cek Stok Darah | SediaDarah.id</title>

    <link rel="stylesheet" href="../style1.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body style="background-image: url('../images/bg-dashboard.png'); background-size: cover; background-position: center;">

    <?php include "sidebar.php"; ?>

    <div class="main p-4">

        <h2 class="fw-bold mb-3">Cek Stok Darah</h2>

        <p>Pilih Rumah Sakit untuk melihat stok darah terbaru.</p>

        <!-- FILTER PILIH RS -->
        <form method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-6">
                    <select name="rs" class="form-control" required>
                        <option value="">-- Pilih Rumah Sakit --</option>
                        <?php while ($d = mysqli_fetch_assoc($rs)) { ?>
                            <option value="<?= $d['id']; ?>" <?= ($selected_rs == $d['id']) ? "selected" : "" ?>>
                                <?= $d['nama_rs']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <button class="btn btn-danger w-100">Tampilkan</button>
                </div>
            </div>
        </form>

        <!-- TABEL STOK DARAH -->
        <div class="card p-4 shadow" style="background:#fff;">

            <?php if ($selected_rs != ""): ?>

                <h4 class="mb-3">Stok Darah di Rumah Sakit</h4>

                <table class="table table-bordered table-striped">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>Golongan Darah</th>
                            <th>Jumlah Kantong</th>
                            <th>Terakhir Update</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;
                        $stok = mysqli_query(
                            $koneksi,
                            "SELECT * FROM stok_darah 
                         WHERE rs_id='$selected_rs' 
                         ORDER BY goldarah ASC"
                        );

                        if (mysqli_num_rows($stok) === 0) {
                            echo "<tr><td colspan='4' class='text-center'>Belum ada data stok darah</td></tr>";
                        }

                        while ($s = mysqli_fetch_assoc($stok)) { ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $s['goldarah']; ?></td>
                                <td><?= $s['jumlah']; ?></td>
                                <td><?= $s['tanggal_update']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

            <?php else: ?>

                <p class="text-muted">Silakan pilih rumah sakit terlebih dahulu.</p>

            <?php endif; ?>

        </div>

    </div>

</body>

</html>