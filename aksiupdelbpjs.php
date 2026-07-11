<?php
include "komponen/koneksi.php";

// Fungsi untuk menampilkan SweetAlert dan redirect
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

// ============ DELETE ============ 
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $delete = mysqli_query($conn, "DELETE FROM bpjs_asuransi WHERE id_bpjs='$id'");

    if ($delete) {
        sweetAlertRedirect('success', 'Data berhasil dihapus!', 'viewbpjs.php');
    } else {
        sweetAlertRedirect('error', 'Gagal menghapus data!', 'viewbpjs.php');
    }
}

// ============ UPDATE ============
if (isset($_POST['update'])) {
    $id = $_POST['id_bpjs'];
    $diagnosis = $_POST['diagnosis'];
    $detail_diagnosis = $_POST['detail_diagnosis'];
    $tarif_k1 = $_POST['tarif_k1'];
    $tarif_k2 = $_POST['tarif_k2'];
    $tarif_k3 = $_POST['tarif_k3'];
    $keterangan = $_POST['keterangan'];

    $sql = "UPDATE bpjs_asuransi 
            SET diagnosis='$diagnosis', detail_diagnosis='$detail_diagnosis',
                tarif_k1='$tarif_k1', tarif_k2='$tarif_k2', tarif_k3='$tarif_k3',
                keterangan='$keterangan'
            WHERE id_bpjs='$id'";

    $update = mysqli_query($conn, $sql);

    if ($update) {
        sweetAlertRedirect('success', 'Data berhasil diupdate!', 'viewbpjs.php');
    } else {
        sweetAlertRedirect('error', 'Gagal mengupdate data!', 'viewbpjs.php');
    }
}
