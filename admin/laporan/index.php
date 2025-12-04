<?php
include "../../koneksi.php";


// Ambil filter
$tgl    = isset($_GET['tgl']) ? $_GET['tgl'] : "";
$rs     = isset($_GET['rs']) ? $_GET['rs'] : "";
$status = isset($_GET['status']) ? $_GET['status'] : "";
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
    <title>Laporan Sistem | Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include "../sidebar.php"; ?>

    <div class="main p-4">

        <h1 class="mb-4">Laporan Sistem</h1>

        <!-- FILTER -->
        <div class="card p-3 mb-3 shadow-sm">
            <form method="GET">
                <div class="row">

                    <div class="col-md-3">
                        <label>Filter Tanggal</label>
                        <input type="date" name="tgl" class="form-control" value="<?= $tgl ?>">
                    </div>

                    <div class="col-md-3">
                        <label>Rumah Sakit</label>
                        <select name="rs" class="form-control">
                            <option value="">Semua</option>
                            <?php
                            $rslist = mysqli_query($koneksi, "SELECT * FROM rumah_sakit");
                            while ($r = mysqli_fetch_assoc($rslist)) {
                                $sel = ($rs == $r['id']) ? "selected" : "";
                                echo "<option value='$r[id]' $sel>$r[nama_rs]</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">Semua</option>
                            <?php
                            foreach (['pending', 'diproses', 'menuju', 'selesai', 'ditolak'] as $s) {
                                $sel = ($status == $s) ? "selected" : "";
                                echo "<option $sel>$s</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <button class="btn btn-danger w-100">Filter</button>
                    </div>

                </div>
            </form>
        </div>


        <!-- ==========================
     LAPORAN BOOKING
     ========================== -->
        <div class="card p-3 shadow mb-4">
            <h4 class="mb-3">Laporan Booking Donor</h4>

            <table class="table table-bordered">
                <thead class="table-danger">
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Rumah Sakit</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $where = "WHERE 1=1";

                    if ($tgl)    $where .= " AND booking.tanggal = '$tgl'";
                    if ($rs)     $where .= " AND booking.rs_id = '$rs'";
                    if ($status) $where .= " AND booking.status = '$status'";

                    $q = "
SELECT booking.*, users.nama, rumah_sakit.nama_rs
FROM booking
JOIN users ON users.id = booking.user_id
JOIN rumah_sakit ON rumah_sakit.id = booking.rs_id
$where
ORDER BY booking.id DESC
";

                    $data = mysqli_query($koneksi, $q);
                    $no = 1;

                    while ($d = mysqli_fetch_assoc($data)) {
                        echo "
    <tr>
        <td>$no</td>
        <td>$d[nama]</td>
        <td>$d[nama_rs]</td>
        <td>$d[tanggal]</td>
        <td>$d[jam]</td>
        <td>$d[status]</td>
    </tr>
    ";
                        $no++;
                    }

                    if ($no == 1) echo "<tr><td colspan='6' class='text-center'>Tidak ada data</td></tr>";
                    ?>
                </tbody>
            </table>
        </div>



        <!-- ==========================
     LAPORAN DONOR RUMAH
     ========================== -->
        <div class="card p-3 shadow mb-4">
            <h4 class="mb-3">Laporan Donor dari Rumah</h4>

            <table class="table table-bordered">
                <thead class="table-danger">
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Alamat Jemput</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Petugas</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $where = "WHERE 1=1";

                    if ($tgl)    $where .= " AND donor_rumah.tanggal = '$tgl'";
                    if ($status) $where .= " AND donor_rumah.status = '$status'";

                    $q = "
SELECT donor_rumah.*, users.nama
FROM donor_rumah
JOIN users ON users.id = donor_rumah.user_id
$where
ORDER BY donor_rumah.id DESC
";

                    $data = mysqli_query($koneksi, $q);
                    $no = 1;

                    while ($d = mysqli_fetch_assoc($data)) {
                        echo "
    <tr>
        <td>$no</td>
        <td>$d[nama]</td>
        <td>$d[alamat_jemput]</td>
        <td>$d[tanggal]</td>
        <td>$d[jam]</td>
        <td>$d[status]</td>
        <td>$d[petugas]</td>
    </tr>
    ";
                        $no++;
                    }

                    if ($no == 1) echo "<tr><td colspan='7' class='text-center'>Tidak ada data</td></tr>";
                    ?>
                </tbody>
            </table>
        </div>



        <!-- ==========================
     LAPORAN STOK DARAH
     ========================== -->
        <div class="card p-3 shadow mb-4">
            <h4 class="mb-3">Laporan Stok Darah</h4>

            <table class="table table-bordered">
                <thead class="table-danger">
                    <tr>
                        <th>No</th>
                        <th>Rumah Sakit</th>
                        <th>Golongan</th>
                        <th>Jumlah</th>
                        <th>Update Terakhir</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $q = "
SELECT stok_darah.*, rumah_sakit.nama_rs
FROM stok_darah
JOIN rumah_sakit ON rumah_sakit.id = stok_darah.rs_id
ORDER BY stok_darah.id DESC
";

                    $data = mysqli_query($koneksi, $q);
                    $no = 1;

                    while ($d = mysqli_fetch_assoc($data)) {
                        echo "
    <tr>
        <td>$no</td>
        <td>$d[nama_rs]</td>
        <td>$d[goldarah]</td>
        <td>$d[jumlah]</td>
        <td>$d[tanggal_update]</td>
    </tr>
    ";
                        $no++;
                    }

                    if ($no == 1) echo "<tr><td colspan='5' class='text-center'>Tidak ada data</td></tr>";
                    ?>
                </tbody>
            </table>

        </div>


    </div><!-- END MAIN -->

</body>

</html>