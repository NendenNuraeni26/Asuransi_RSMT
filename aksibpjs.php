<?php
include "komponen/koneksi.php";

// Cek apakah form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $diagnosis = mysqli_real_escape_string($conn, $_POST['diagnosis']);
    $detail_diagnosis = mysqli_real_escape_string($conn, $_POST['detail_diagnosis']);
    $tarif_k1 = (int) $_POST['tarif_k1'];
    $tarif_k2 = (int) $_POST['tarif_k2'];
    $tarif_k3 = (int) $_POST['tarif_k3'];
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $query = "INSERT INTO bpjs_asuransi (diagnosis, detail_diagnosis, tarif_k1, tarif_k2, tarif_k3, keterangan)
              VALUES ('$diagnosis', '$detail_diagnosis', '$tarif_k1', '$tarif_k2', '$tarif_k3', '$keterangan')";

    if (mysqli_query($conn, $query)) {
        echo "
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data berhasil disimpan!',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = 'viewbpjs.php';
                });
            </script>
        </body>
        </html>
        ";
    } else {
        echo "
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Gagal menyimpan data: " . mysqli_error($conn) . "',
                    confirmButtonText: 'Coba Lagi'
                }).then(() => {
                    window.location.href = 'formbpjs.php';
                });
            </script>
        </body>
        </html>
        ";
    }
}
