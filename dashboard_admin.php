<?php
session_start();
include "configlgn.php";

// Cek role admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
    exit;
}

/* ==========================
   QUERY STATISTIK DASHBOARD
   ========================== */

// Total pendonor
$q_pendonor = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pendonor");
$pendonor = mysqli_fetch_assoc($q_pendonor)['total'];

// Total permintaan hari ini
$today = date("Y-m-d");
$q_permintaan = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM permintaan_darah WHERE DATE(created_at)='$today'"
);
$permintaan_hari_ini = mysqli_fetch_assoc($q_permintaan)['total'];

// Total stok darah (jumlah semua stok)
$q_stok = mysqli_query($conn, "SELECT SUM(jumlah_stok) AS total FROM stok_darah");
$stok_total = mysqli_fetch_assoc($q_stok)['total'];
if ($stok_total === NULL) {
    $stok_total = 0;
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SediaDarah.id</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style1.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-light bg-white shadow-sm px-4 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <img src="logo.png" class="navbar-logo me-2">
            <span class="app-title">
                SediaDarah.id <span class="role-text">| Admin</span>
            </span>
        </div>
        <a href="logout.php" class="btn btn-danger px-4">LOGOUT</a>
    </nav>

    <div class="d-flex">

        <!-- SIDEBAR -->
        <div class="sidebar">
            <ul class="menu-list">
                <li><a href="dashboard_admin.php" class="active">Dashboard</a></li>
                <li><a href="pendonor.php">Data Pendonor</a></li>
                <li><a href="permintaan.php">Permintaan Darah</a></li>
                <li><a href="stok.php">Stok Darah</a></li>
                <li><a href="laporan.php">Laporan</a></li>
            </ul>
        </div>

        <!-- MAIN CONTENT -->
        <div class="content p-4">

            <h3 class="fw-bold mb-4">Selamat Datang Admin</h3>

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="dashboard-card">
                        <h6>Total Pendonor</h6>
                        <h2 class="text-danger"><?= $pendonor ?></h2>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="dashboard-card">
                        <h6>Permintaan Hari Ini</h6>
                        <h2 class="text-danger"><?= $permintaan_hari_ini ?></h2>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="dashboard-card">
                        <h6>Total Stok Darah</h6>
                        <h2 class="text-danger"><?= $stok_total ?></h2>
                    </div>
                </div>

            </div>

        </div>

    </div>

</body>

</html>