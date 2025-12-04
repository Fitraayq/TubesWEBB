<?php
session_start();
include "koneksi.php";

// Jika sudah login
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin' && isset($_COOKIE['login_admin'])) {
        echo "<script>window.location='admin/dashboard.php';</script>";
        exit;
    }
    if ($_SESSION['role'] == 'user' && isset($_COOKIE['login_user'])) {
        echo "<script>window.location='user/dashboard.php';</script>";
        exit;
    }
}

// Proses login
$triggerLoading = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Default Admin
    if ($username === "admin" && $password === "admin123") {

        $_SESSION['role'] = "admin";
        setcookie("login_admin", "active", time() + 1800, "/");

        // TIDAK PAKAI EXIT!
        $triggerLoading = "admin/dashboard.php";
    }

    // LOGIN USER
    else {
        $q = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$username' LIMIT 1");

        if (mysqli_num_rows($q) > 0) {
            $row = mysqli_fetch_assoc($q);

            if (password_verify($password, $row['password'])) {

                $_SESSION['role'] = "user";
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];

                setcookie("login_user", "active", time() + 1800, "/");

                $triggerLoading = "user/dashboard.php";
            }
        }

        if ($triggerLoading == "") {
            echo "<script>alert('Username / Password salah!');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | SediaDarah.id</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="style_login.css">
</head>

<body class="fade-body">

    <!-- ======================= -->
    <!-- FUNGSI LOADING -->
    <!-- ======================= -->
    <script>
        function showBloodLoading(targetPage) {

            const loader = document.getElementById("bloodLoading");

            loader.style.display = "flex";

            setTimeout(() => loader.classList.add("fade-out"), 1200);

            setTimeout(() => window.location.href = targetPage, 2000);
        }
    </script>

    <!-- Trigger loading jika login sukses -->
    <?php if ($triggerLoading != "") { ?>
        <script>
            setTimeout(() => showBloodLoading("<?= $triggerLoading ?>"), 200);
        </script>
    <?php } ?>

    <!-- ======================= -->
    <!-- LOADING ANIMATION -->
    <!-- ======================= -->
    <div id="bloodLoading">
        <div class="blood-drop drop1"></div>
        <div class="blood-drop drop2"></div>
        <div class="blood-drop drop3"></div>
        <img src="logo.png" class="blood-logo">
        <div class="blood-pool"></div>
    </div>

    <div class="container">

        <div class="left-side">
            <img src="Logo-full.png" class="brand-full">
        </div>

        <!-- LOGIN CARD -->
        <div class="login-card cardPop">

            <img src="logo.png" class="card-logo logoPop">

            <h2 class="login-title fade-in-slow">Masuk ke SediaDarah.id</h2>

            <form method="POST" class="fade-in-delay">

                <input type="text" name="username" placeholder="Masukkan Email" required class="smooth-input">
                <input type="password" name="password" placeholder="Masukkan Password" required class="smooth-input">

                <div class="button-row">
                    <button type="button" class="btn-outline" data-bs-toggle="modal" data-bs-target="#modalRegister">
                        Daftar
                    </button>

                    <button type="submit" class="btn-primary">Login</button>
                </div>

            </form>

        </div>

    </div>

    <!-- MODAL REGISTER -->
    <div class="modal fade" id="modalRegister" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content login-animated p-3">

                <form method="POST" action="register_process.php">

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Daftar Akun Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <input type="text" name="nama" placeholder="Nama Lengkap" class="form-control mb-2" required>
                        <input type="text" name="username" placeholder="Username" class="form-control mb-2" required>
                        <input type="email" name="email" placeholder="Email" class="form-control mb-2" required>
                        <input type="password" name="password" placeholder="Password" class="form-control mb-2" required>
                        <input type="password" name="password2" placeholder="Konfirmasi Password" class="form-control mb-2" required>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Daftar</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

</body>

</html>