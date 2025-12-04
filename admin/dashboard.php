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

<?php
include "../koneksi.php";

// =============================
// 1. Booking per Bulan
// =============================
$bookingData = array_fill(1, 12, 0);
$qBooking = mysqli_query($koneksi, "
    SELECT MONTH(tanggal) AS bulan, COUNT(*) AS total 
    FROM booking 
    GROUP BY MONTH(tanggal)
");
while ($row = mysqli_fetch_assoc($qBooking)) {
    $bookingData[$row['bulan']] = $row['total'];
}

// =============================
// 2. Donor Rumah per Bulan
// =============================
$rumahData = array_fill(1, 12, 0);
$qRumah = mysqli_query($koneksi, "
    SELECT MONTH(tanggal) AS bulan, COUNT(*) AS total 
    FROM donor_rumah 
    GROUP BY MONTH(tanggal)
");
while ($row = mysqli_fetch_assoc($qRumah)) {
    $rumahData[$row['bulan']] = $row['total'];
}

// =============================
// 3. Stok darah per golongan
// =============================
$stokLabel = [];
$stokJumlah = [];
$qStok = mysqli_query($koneksi, "
    SELECT goldarah, SUM(jumlah) AS total 
    FROM stok_darah 
    GROUP BY goldarah
");
while ($row = mysqli_fetch_assoc($qStok)) {
    $stokLabel[] = $row['goldarah'];
    $stokJumlah[] = $row['total'];
}

// =============================
// 4. RS paling banyak menerima Booking
// =============================
$labelRS = [];
$jumlahRS = [];
$qRS = mysqli_query($koneksi, "
    SELECT rumah_sakit.nama_rs, COUNT(booking.id) AS total
    FROM booking
    INNER JOIN rumah_sakit ON rumah_sakit.id = booking.rs_id
    GROUP BY booking.rs_id
");
while ($row = mysqli_fetch_assoc($qRS)) {
    $labelRS[] = $row['nama_rs'];
    $jumlahRS[] = $row['total'];
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | SediaDarah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style1.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

    <?php include "sidebar.php"; ?>

    <div class="main p-4">

        <h2>Dashboard Statistik</h2>

        <!-- ROW 1 -->
        <div class="row mt-4">

            <!-- Grafik Booking -->
            <div class="col-md-6">
                <div class="card p-3 shadow">
                    <h5>Booking Donor per Bulan</h5>
                    <canvas id="chartBooking"></canvas>
                </div>
            </div>

            <!-- Grafik Donor Rumah -->
            <div class="col-md-6">
                <div class="card p-3 shadow">
                    <h5>Donor dari Rumah per Bulan</h5>
                    <canvas id="chartRumah"></canvas>
                </div>
            </div>

        </div>

        <!-- ROW 2 -->
        <div class="row mt-4">

            <!-- Grafik Stok Darah -->
            <div class="col-md-6">
                <div class="card p-3 shadow">
                    <h5>Stok Darah per Golongan</h5>
                    <canvas id="chartStok"></canvas>
                </div>
            </div>

            <!-- Grafik RS Terbanyak -->
            <div class="col-md-6">
                <div class="card p-3 shadow">
                    <h5>RS Paling Banyak Menerima Donor</h5>
                    <canvas id="chartRS"></canvas>
                </div>
            </div>

        </div>

    </div>

    <!-- DATA REAL → dikirim ke JS -->
    <script>
        const bookingReal = <?= json_encode(array_values($bookingData)); ?>;
        const rumahReal = <?= json_encode(array_values($rumahData)); ?>;
        const stokLabel = <?= json_encode($stokLabel); ?>;
        const stokJumlah = <?= json_encode($stokJumlah); ?>;
        const labelRS = <?= json_encode($labelRS); ?>;
        const jumlahRS = <?= json_encode($jumlahRS); ?>;
    </script>

    <!-- GRAFIK BOOKING -->
    <script>
        new Chart(document.getElementById('chartBooking'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Total Booking',
                    data: bookingReal,
                    borderColor: 'red',
                    backgroundColor: 'rgba(255,0,0,0.2)',
                    tension: 0.3
                }]
            }
        });
    </script>

    <!-- GRAFIK DONOR RUMAH -->
    <script>
        new Chart(document.getElementById('chartRumah'), {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Donor dari Rumah',
                    data: rumahReal,
                    backgroundColor: 'rgba(0,123,255,0.7)'
                }]
            }
        });
    </script>

    <!-- GRAFIK STOK DARAH -->
    <script>
        new Chart(document.getElementById('chartStok'), {
            type: 'pie',
            data: {
                labels: stokLabel,
                datasets: [{
                    label: 'Stok Darah',
                    data: stokJumlah,
                    backgroundColor: [
                        '#ff6384', '#36a2eb', '#cc65fe', '#ffce56',
                        '#ffa600', '#4bc0c0', '#d63384', '#6f42c1'
                    ]
                }]
            }
        });
    </script>

    <!-- GRAFIK RS PALING BANYAK -->
    <script>
        new Chart(document.getElementById('chartRS'), {
            type: 'bar',
            data: {
                labels: labelRS,
                datasets: [{
                    label: 'Jumlah Booking',
                    data: jumlahRS,
                    backgroundColor: 'rgba(255,99,132,0.7)'
                }]
            }
        });
    </script>

</body>

</html>