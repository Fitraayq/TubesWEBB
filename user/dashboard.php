<?php
session_start();

if (!isset($_SESSION['role'])) {
    echo "<script>
            alert('Silakan login terlebih dahulu.');
            window.location = '../login.php';
          </script>";
    exit;
} ?>
<?php
include "../koneksi.php";

// Proteksi: hanya role user
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE id='$user_id'"));
?>



<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>User Dashboard | SediaDarah.id</title>

    <link rel="stylesheet" href="../style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-image: url('../bg-dashboard.png'); background-size: cover; background-position: center;">

    <?php include "sidebar.php"; ?>

    <div class="main p-4">

        <h1 class="mb-3">Halo, <?= $data['nama']; ?> 👋</h1>
        <p>Selamat datang di SediaDarah.id — aplikasi cek stok darah dan layanan donor modern.</p>

        <!-- KARTU INFORMASI -->
        <div class="row mt-4">

            <div class="col-md-4">
                <div class="card shadow p-3 text-center">
                    <i class="fa-solid fa-heart-circle-plus fa-3x text-danger"></i>
                    <h4 class="mt-2">Golongan Darah Anda</h4>
                    <h2 class="fw-bold text-danger"><?= $data['goldarah']; ?></h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow p-3 text-center">
                    <i class="fa-solid fa-calendar-check fa-3x text-danger"></i>
                    <h4 class="mt-2">Booking Terakhir</h4>

                    <?php
                    $book = mysqli_query(
                        $koneksi,
                        "SELECT * FROM booking WHERE user_id='$user_id' ORDER BY id DESC LIMIT 1"
                    );
                    if (mysqli_num_rows($book) > 0) {
                        $b = mysqli_fetch_assoc($book);
                        echo "<p>" . $b['tanggal'] . " (" . $b['status'] . ")</p>";
                    } else {
                        echo "<p>Belum ada booking</p>";
                    }
                    ?>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow p-3 text-center">
                    <i class="fa-solid fa-house-medical fa-3x text-danger"></i>
                    <h4 class="mt-2">Donor dari Rumah</h4>

                    <?php
                    $dr = mysqli_query(
                        $koneksi,
                        "SELECT * FROM donor_rumah WHERE user_id='$user_id' ORDER BY id DESC LIMIT 1"
                    );
                    if (mysqli_num_rows($dr) > 0) {
                        $drr = mysqli_fetch_assoc($dr);
                        echo "<p>" . $drr['tanggal'] . " (" . $drr['status'] . ")</p>";
                    } else {
                        echo "<p>Belum pernah donor dari rumah</p>";
                    }
                    ?>
                </div>
            </div>

        </div>

        <!-- MENU CEPAT -->
        <h3 class="mt-5 mb-3">Akses Cepat</h3>

        <div class="row">

            <div class="col-md-3">
                <a href="cekstok.php" class="quick-btn shadow">
                    <i class="fa-solid fa-droplet fa-2x"></i>
                    <p>Cek Stok Darah</p>
                </a>
            </div>

            <div class="col-md-3">
                <a href="booking.php" class="quick-btn shadow">
                    <i class="fa-solid fa-calendar-check fa-2x"></i>
                    <p>Booking Donor</p>
                </a>
            </div>

            <div class="col-md-3">
                <a href="donorrumah.php" class="quick-btn shadow">
                    <i class="fa-solid fa-house-medical fa-2x"></i>
                    <p>Donor dari Rumah</p>
                </a>
            </div>

            <div class="col-md-3">
                <a href="profile.php" class="quick-btn shadow">
                    <i class="fa-solid fa-user fa-2x"></i>
                    <p>Profil</p>
                </a>
            </div>

        </div>

    </div>

</body>

</html>