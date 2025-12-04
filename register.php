<?php
session_start();
include "configlgn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password !== $confirm) {
        echo "<script>alert('Password tidak sama!');</script>";
    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users(username, password) VALUES('$username', '$hash')";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Username sudah digunakan!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Daftar User</title>
</head>

<body>

    <h2>Form Pendaftaran User</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <input type="password" name="confirm" placeholder="Konfirmasi Password" required><br><br>
        <button type="submit">Daftar</button>
    </form>

</body>

</html>