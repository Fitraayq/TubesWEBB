<?php
include "../../koneksi.php";
?>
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


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Booking Donor | Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

    <?php include "../sidebar.php"; ?>

    <div class="main p-4">

        <h1 class="mb-4">Kelola Booking Donor</h1>

        <div class="card p-3 shadow">

            <table class="table table-bordered table-striped">
                <thead class="table-danger">
                    <tr>
                        <th>No</th>
                        <th>Nama User</th>
                        <th>Rumah Sakit</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;
                    $query = mysqli_query(
                        $koneksi,
                        "SELECT booking.*, users.nama, rumah_sakit.nama_rs 
     FROM booking 
     INNER JOIN users ON users.id = booking.user_id
     INNER JOIN rumah_sakit ON rumah_sakit.id = booking.rs_id
     ORDER BY booking.id DESC"
                    );

                    $status_color = [
                        'pending'  => 'badge bg-warning',
                        'diterima' => 'badge bg-success',
                        'selesai'  => 'badge bg-primary',
                        'batal'    => 'badge bg-danger'
                    ];

                    while ($d = mysqli_fetch_array($query)) { ?>
                        <tr id="row-<?= $d['id'] ?>">
                            <td><?= $no++; ?></td>
                            <td><?= $d['nama']; ?></td>
                            <td><?= $d['nama_rs']; ?></td>
                            <td><?= $d['tanggal']; ?></td>
                            <td><?= $d['jam']; ?></td>
                            <td class="status-cell">
                                <span class="<?= $status_color[$d['status']] ?>"><?= $d['status']; ?></span>
                            </td>
                            <td>

                                <!-- TOMBOL MODAL EDIT -->
                                <button class="btn btn-warning btn-sm"
                                    onclick="openStatusModal(<?= $d['id']; ?>, '<?= $d['status']; ?>')">
                                    Edit Status
                                </button>

                                <a href="edit_data.php?id=<?= $d['id']; ?>"
                                    class="btn btn-info btn-sm text-white">Edit Data</a>

                                <a href="hapus.php?id=<?= $d['id']; ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus booking ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>

                </tbody>
            </table>

        </div>
    </div>


    <!-- =============================
     MODAL EDIT STATUS
================================= -->
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Ubah Status Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="booking_id">

                    <label class="fw-bold">Status Baru</label>
                    <select id="status_select" class="form-control">
                        <option>pending</option>
                        <option>diterima</option>
                        <option>selesai</option>
                        <option>batal</option>
                    </select>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-danger" onclick="updateStatus()">Update</button>
                </div>

            </div>
        </div>
    </div>


    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        // buka modal dan isi data
        function openStatusModal(id, status) {
            $('#booking_id').val(id);
            $('#status_select').val(status);

            var modal = new bootstrap.Modal(document.getElementById('statusModal'));
            modal.show();
        }

        // update status via AJAX
        function updateStatus() {

            let id = $('#booking_id').val();
            let status = $('#status_select').val();

            $.post("update_status_ajax.php", {
                    id: id,
                    status: status
                },
                function(response) {

                    // update status di tabel tanpa refresh
                    $('#row-' + id + ' .status-cell').html(response);

                    alert("Status berhasil diperbarui!");

                    // tutup modal
                    var modal = bootstrap.Modal.getInstance(document.getElementById('statusModal'));
                    modal.hide();
                }
            );
        }
    </script>

</body>

</html>