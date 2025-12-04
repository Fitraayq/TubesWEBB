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
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE id='$user_id'"));

// UPDATE PROFIL
if (isset($_POST['update_profil'])) {

    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $no_hp  = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $goldarah = $_POST['goldarah'];

    mysqli_query($koneksi, "
        UPDATE users SET 
            nama='$nama',
            no_hp='$no_hp',
            alamat='$alamat',
            goldarah='$goldarah'
        WHERE id='$user_id'
    ");

    echo "<script>alert('Profil berhasil diperbarui!'); window.location='profile.php';</script>";
}

// UPDATE PASSWORD
if (isset($_POST['update_password'])) {

    $pass_lama = $_POST['pass_lama'];
    $pass_baru = $_POST['pass_baru'];
    $pass_konf = $_POST['pass_konf'];

    // Verifikasi password lama
    if (!password_verify($pass_lama, $data['password'])) {
        echo "<script>alert('Password lama salah!');</script>";
    } else if ($pass_baru !== $pass_konf) {
        echo "<script>alert('Konfirmasi password baru tidak cocok!');</script>";
    } else {

        $hash = password_hash($pass_baru, PASSWORD_DEFAULT);

        mysqli_query($koneksi, "
            UPDATE users SET password='$hash' WHERE id='$user_id'
        ");

        echo "<script>alert('Password berhasil diubah!'); window.location='profile.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Profil User | SediaDarah.id</title>

    <link rel="stylesheet" href="../style1.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body style="background-image: url('..//images/bg-dashboard.png'); background-size: cover; background-position: center;">

    <?php include "sidebar.php"; ?>

    <div class="main p-4">

        <h2 class="fw-bold mb-3">Profil Saya</h2>
        <p>Kelola informasi akun dan keamanan Anda.</p>

        <div class="row">

            <!-- PROFIL -->
            <div class="col-md-6">
                <div class="card p-4 shadow" style="background:#fff;">

                    <h4><i class="fa-solid fa-user"></i> Data Profil</h4>
                    <hr>

                    <form method="POST">

                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control mb-2" value="<?= $data['nama']; ?>" required>

                        <label>Golongan Darah</label>
                        <select name="goldarah" class="form-control mb-2" required>
                            <?php
                            $gol = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                            foreach ($gol as $g) {
                                $s = ($data['goldarah'] == $g) ? "selected" : "";
                                echo "<option $s>$g</option>";
                            }
                            ?>
                        </select>

                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control mb-2" value="<?= $data['no_hp']; ?>" required>

                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control mb-3" required><?= $data['alamat']; ?></textarea>

                        <button type="submit" name="update_profil" class="btn btn-danger px-4">
                            <i class="fa-solid fa-save"></i> Simpan Perubahan
                        </button>

                    </form>

                </div>
            </div>

            <!-- GANTI PASSWORD -->
            <div class="col-md-6">
                <div class="card p-4 shadow" style="background:#fff;">

                    <h4><i class="fa-solid fa-lock"></i> Ganti Password</h4>
                    <hr>

                    <form method="POST">

                        <label>Password Lama</label>
                        <input type="password" name="pass_lama" class="form-control mb-2" required>

                        <label>Password Baru</label>
                        <input type="password" name="pass_baru" class="form-control mb-2" required>

                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="pass_konf" class="form-control mb-3" required>

                        <button type="submit" name="update_password" class="btn btn-dark px-4">
                            <i class="fa-solid fa-key"></i> Ubah Password
                        </button>

                    </form>

                </div>
            </div>

        </div>

    </div>

</body>

</html>