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

// Proteksi user
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Proses form Donor dari Rumah
if (isset($_POST['kirim'])) {

    $alamat_jemput = mysqli_real_escape_string($koneksi, $_POST['alamat_jemput']);
    $tanggal       = $_POST['tanggal'];
    $jam           = $_POST['jam'];

    mysqli_query($koneksi, "
        INSERT INTO donor_rumah (user_id, alamat_jemput, tanggal, jam, status)
        VALUES ('$user_id', '$alamat_jemput', '$tanggal', '$jam', 'pending')
    ");

    echo "<script>alert('Permohonan Donor dari Rumah berhasil dikirim!');</script>";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Donor dari Rumah | SediaDarah.id</title>

    <link rel="stylesheet" href="../style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-image: url('..//images/bg-dashboard.png'); background-size: cover; background-position: center;">

    <?php include "sidebar.php"; ?>

    <div class="main p-4">

        <h2 class="fw-bold mb-3">Donor dari Rumah</h2>
        <p>Layanan penjemputan darah ke rumah Anda oleh petugas.</p>

        <!-- FORM DONOR DARI RUMAH -->
        <div class="card p-4 shadow mb-4" style="background:#fff;">
            <h4 class="mb-3">Form Permohonan Penjemputan</h4>

            <form method="POST">

                <label><b>Alamat Penjemputan</b></label>
                <textarea name="alamat_jemput" class="form-control mb-3" placeholder="Tulis alamat lengkap Anda..." required></textarea>

                <div class="row mb-3">

                    <div class="col-md-6">
                        <label><b>Tanggal Penjemputan</b></label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label><b>Jam Penjemputan</b></label>
                        <input type="time" name="jam" class="form-control" required>
                    </div>

                </div>

                <button type="submit" name="kirim" class="btn btn-danger px-4">
                    <i class="fa-solid fa-house-medical"></i> Kirim Permohonan
                </button>
            </form>
        </div>

        <!-- RIWAYAT PERMOHONAN USER -->
        <div class="card p-4 shadow" style="background:#fff;">
            <h4 class="mb-3">Riwayat Donor dari Rumah</h4>

            <table class="table table-bordered table-striped">
                <thead class="table-danger">
                    <tr>
                        <th>No</th>
                        <th>Alamat Jemput</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Petugas</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query(
                        $koneksi,
                        "SELECT * FROM donor_rumah 
                     WHERE user_id='$user_id'
                     ORDER BY id DESC"
                    );

                    if (mysqli_num_rows($data) == 0) {
                        echo "<tr><td colspan='6' class='text-center'>Belum ada permohonan.</td></tr>";
                    }

                    $warna = [
                        'pending'  => 'bg-warning',
                        'diproses' => 'bg-info text-white',
                        'menuju'   => 'bg-primary text-white',
                        'selesai'  => 'bg-success text-white',
                        'ditolak'  => 'bg-danger text-white'
                    ];

                    while ($d = mysqli_fetch_assoc($data)) { ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $d['alamat_jemput']; ?></td>
                            <td><?= $d['tanggal']; ?></td>
                            <td><?= $d['jam']; ?></td>
                            <td><span class="badge <?= $warna[$d['status']] ?>"><?= $d['status']; ?></span></td>
                            <td><?= $d['petugas'] ? $d['petugas'] : '-'; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>

            </table>
        </div>

    </div>

</body>

</html>