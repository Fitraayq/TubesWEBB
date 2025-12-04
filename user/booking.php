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

// Proteksi akses user
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil daftar rumah sakit
$rs = mysqli_query($koneksi, "SELECT * FROM rumah_sakit ORDER BY nama_rs ASC");

// Proses booking
if (isset($_POST['booking'])) {

    $rs_id   = $_POST['rs_id'];
    $tanggal = $_POST['tanggal'];
    $jam     = $_POST['jam'];

    mysqli_query($koneksi, "
        INSERT INTO booking (user_id, rs_id, tanggal, jam, status)
        VALUES ('$user_id', '$rs_id', '$tanggal', '$jam', 'pending')
    ");

    echo "<script>alert('Booking berhasil! Tunggu konfirmasi Petugas.');</script>";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Booking Donor | SediaDarah.id</title>

    <link rel="stylesheet" href="../style1.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body style="background-image: url('../images/bg-dashboard.png'); background-size: cover; background-position: center;">

    <?php include "sidebar.php"; ?>

    <div class="main p-4">

        <h2 class="fw-bold mb-3">Booking Donor Darah</h2>
        <p>Pilih rumah sakit dan jadwal untuk melakukan donor darah.</p>

        <!-- FORM BOOKING -->
        <div class="card p-4 shadow mb-4" style="background:#fff;">

            <h4 class="mb-3">Form Booking Donor</h4>

            <form method="POST">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label><b>Pilih Rumah Sakit</b></label>
                        <select name="rs_id" class="form-control" required>
                            <option value="">-- Pilih RS --</option>
                            <?php while ($r = mysqli_fetch_assoc($rs)) { ?>
                                <option value="<?= $r['id']; ?>"><?= $r['nama_rs']; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label><b>Tanggal</b></label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label><b>Jam</b></label>
                        <input type="time" name="jam" class="form-control" required>
                    </div>
                </div>

                <button type="submit" name="booking" class="btn btn-danger px-4">
                    <i class="fa-solid fa-calendar-check"></i> Booking
                </button>

            </form>
        </div>

        <!-- RIWAYAT BOOKING USER -->
        <div class="card p-4 shadow" style="background:#fff;">

            <h4 class="mb-3">Riwayat Booking Anda</h4>

            <table class="table table-bordered table-striped">
                <thead class="table-danger">
                    <tr>
                        <th>No</th>
                        <th>Rumah Sakit</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query(
                        $koneksi,
                        "SELECT booking.*, rumah_sakit.nama_rs
                     FROM booking 
                     INNER JOIN rumah_sakit ON rumah_sakit.id = booking.rs_id
                     WHERE booking.user_id='$user_id'
                     ORDER BY booking.id DESC"
                    );

                    if (mysqli_num_rows($data) == 0) {
                        echo "<tr><td colspan='5' class='text-center'>Belum ada riwayat booking.</td></tr>";
                    }

                    $warna = [
                        'pending'  => 'bg-warning p-2',
                        'diproses' => 'bg-info text-white',
                        'menuju'   => 'bg-primary text-white',
                        'selesai'  => 'bg-success text-white',
                        'ditolak'  => 'bg-danger text-white'
                    ];

                    while ($d = mysqli_fetch_assoc($data)) { ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $d['nama_rs']; ?></td>
                            <td><?= $d['tanggal']; ?></td>
                            <td><?= $d['jam']; ?></td>
                            <td>
                                <span class="badge <?= $warna[$d['status']] ?>">
                                    <?= $d['status']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>

    </div>

</body>

</html>