<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<div class="sidebar">

    <div class="brand">
        <img src="<?php
                    if (file_exists('../logo.png')) {
                        echo '../logo.png';
                    } elseif (file_exists('../../logo.png')) {
                        echo '../../logo.png';
                    } else {
                        echo 'logo.png';
                    }
                    ?>" class="logo">
        <h2>SediaDarah</h2>
    </div>

    <ul>
        <li><a href="/prak%20WebB/DarahKita.id/admin/dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
        <li><a href="/prak%20WebB/DarahKita.id/admin/stokdarah/index.php"><i class=" fa-solid fa-hospital"></i> Kelola Rumah Sakit</a></li>
        <li><a href="/prak%20WebB/DarahKita.id/admin/kelolars/rumahsakit.php"><i class="fa-solid fa-droplet"></i> Kelola Stok Darah</a></li>
        <li><a href="/prak%20WebB/DarahKita.id/admin/kelolabooking/index.php"><i class="fa-solid fa-calendar-check"></i> Booking Donor</a></li>
        <li><a href="/prak%20WebB/DarahKita.id/admin/donorrumah/index.php"><i class="fa-solid fa-house-medical"></i> Donor dari Rumah</a></li>
        <li><a href="/prak%20WebB/DarahKita.id/admin/users/index.php"><i class="fa-solid fa-users"></i> Kelola User</a></li>
        <li><a href="/prak%20WebB/DarahKita.id/admin/laporan/index.php"><i class="fa-solid fa-file-lines"></i> Laporan</a></li>
        <li><a href="/prak%20WebB/DarahKita.id/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
    </ul>
</div>