<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama       = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username   = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password   = $_POST['password'];
    $password2  = $_POST['password2'];
    $goldarah   = $_POST['goldarah'];
    $no_hp      = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat     = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    if ($password !== $password2) {
        echo "<script>alert('Password tidak sama!'); window.location='login.php';</script>";
        exit;
    }

    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah terpakai!'); window.location='login.php';</script>";
        exit;
    }

    $pass_hash = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($koneksi, "
        INSERT INTO users (nama, email, password, goldarah, no_hp, alamat)
        VALUES ('$nama', '$username', '$pass_hash', '$goldarah', '$no_hp', '$alamat')
    ");

    echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
}
