<?php
session_start();
include "komponen/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_asuransi = mysqli_real_escape_string($conn, $_POST['nama_asuransi']);
    $syarat        = mysqli_real_escape_string($conn, $_POST['syarat']);

    $query = "INSERT INTO asuransi_nonbpjs (nama_asuransi, syarat)
              VALUES ('$nama_asuransi', '$syarat')";

    if (mysqli_query($conn, $query)) {
        $status = "success";
        $pesan  = "Data Asuransi Non-BPJS berhasil disimpan!";
        $redirect = "viewnonbpjs.php";
    } else {
        $status = "error";
        $pesan  = "Gagal menyimpan data: " . mysqli_error($conn);
        $redirect = "formnonbpjs.php";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Aksi Asuransi Non-BPJS</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <script>
        Swal.fire({
            icon: '<?= $status ?>',
            title: '<?= $pesan ?>',
            showConfirmButton: true,
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = "<?= $redirect ?>";
        });
    </script>
</body>

</html>