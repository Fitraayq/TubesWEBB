<?php
session_start();
include "koneksi.php";

// Jika sudah login
if (isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'admin' && isset($_COOKIE['login_admin'])) {
        header("Location: admin/dashboard.php");
        exit;
    }

    if ($_SESSION['role'] == 'user' && isset($_COOKIE['login_user'])) {
        header("Location: user/dashboard.php");
        exit;
    }
}

// PROSES LOGIN
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Default Admin
    if ($username === "admin" && $password === "admin123") {

        $_SESSION['username'] = "admin";
        $_SESSION['role'] = "admin";

        setcookie("login_admin", "active", time() + (30 * 60), "/");

        header("Location: admin/dashboard.php");
        exit;
    }

    // LOGIN USER DATABASE
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$username' LIMIT 1");

    if (mysqli_num_rows($query) === 1) {

        $row = mysqli_fetch_assoc($query);

        if (password_verify($password, $row['password'])) {

            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = "user";
            $_SESSION['user_id'] = $row['id'];

            setcookie("login_user", "active", time() + (30 * 60), "/");

            header("Location: user/dashboard.php");
            exit;
        }
    }

    echo "<script>alert('Username atau password salah!');</script>";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | SediaDarah.id</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Style -->
    <link rel="stylesheet" href="style_login.css">

</head>

<body class="fade-body">
    <!-- LOADING SCREEN -->
    <div id="loadingScreen" style="display:none;">
        <div class="loading-container">
            <img src="logo.png" class="loading-logo" alt="Logo">
            <div class="pulse"></div>
            <h2 class="loading-text">Memuat<span class="dots">...</span></h2>
        </div>
    </div>


    <div class="container">

        <!-- LEFT SIDE -->
        <div class="left-side fade-in-slow">
            <img src="logo-full.png" class="brand-full smooth-logo" alt="SediaDarah.id">
        </div>

        <!-- LOGIN CARD -->
        <div class="login-card cardPop">

            <img src="logo.png" class="card-logo logoPop" alt="Logo">

            <h2 class="login-title fade-in-delay">Masuk ke SediaDarah.id</h2>

            <form method="POST" class="fade-in-delay">

                <input type="text" name="username" placeholder="Masukkan Username/Email" required class="input smooth-input">

                <input type="password" name="password" placeholder="Masukkan Password" required class="input smooth-input">

                <div class="button-row">
                    <button type="button" class="btn-outline"
                        data-bs-toggle="modal" data-bs-target="#modalRegister">
                        Daftar
                    </button>

                    <button type="submit" class="btn-primary">Login</button>
                </div>
            </form>

        </div>
    </div>

    <!-- ====================== -->
    <!-- MODAL REGISTER -->
    <!-- ====================== -->
    <div class="modal fade" id="modalRegister" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3 login-animated">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Daftar Pengguna Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form method="POST" action="register_process.php">

                    <div class="modal-body">

                        <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Lengkap" required>

                        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>

                        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

                        <input type="password" name="password2" class="form-control mb-2" placeholder="Konfirmasi Password" required>

                        <select name="goldarah" class="form-control mb-2" required>
                            <option value="">Pilih Golongan Darah</option>
                            <option>A+</option>
                            <option>A-</option>
                            <option>B+</option>
                            <option>B-</option>
                            <option>AB+</option>
                            <option>AB-</option>
                            <option>O+</option>
                            <option>O-</option>
                        </select>

                        <input type="text" name="no_hp" class="form-control mb-2" placeholder="No HP" required>

                        <textarea name="alamat" class="form-control mb-2" placeholder="Alamat Lengkap" required></textarea>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Daftar</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>