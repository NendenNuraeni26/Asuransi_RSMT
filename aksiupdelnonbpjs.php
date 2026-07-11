<?php
include "komponen/koneksi.php";

// Fungsi SweetAlert
function sweetAlertRedirect($type, $message, $redirect)
{
    echo "
    <html>
    <head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: '$type',
                title: '$message',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = '$redirect';
            });
        </script>
    </body>
    </html>
    ";
    exit;
}

// DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = mysqli_prepare($conn, "DELETE FROM asuransi_nonbpjs WHERE id_asuransi = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $exec = mysqli_stmt_execute($stmt);

    if ($exec) {
        sweetAlertRedirect('success', 'Data berhasil dihapus!', 'viewnonbpjs.php');
    } else {
        sweetAlertRedirect('error', 'Gagal menghapus data!', 'viewnonbpjs.php');
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $id = (int)$_POST['id_asuransi'];
    $nama = trim($_POST['nama_asuransi']);
    $syarat = trim($_POST['syarat']);

    $stmt = mysqli_prepare($conn, "UPDATE asuransi_nonbpjs SET nama_asuransi=?, syarat=? WHERE id_asuransi=?");
    mysqli_stmt_bind_param($stmt, "ssi", $nama, $syarat, $id);
    $exec = mysqli_stmt_execute($stmt);

    if ($exec) {
        sweetAlertRedirect('success', 'Data berhasil diupdate!', 'viewnonbpjs.php');
    } else {
        sweetAlertRedirect('error', 'Gagal mengupdate data!', 'viewnonbpjs.php');
    }
}
