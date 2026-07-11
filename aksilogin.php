<?php
session_start();
include "komponen/koneksi.php"; // file koneksi

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_username = mysqli_real_escape_string($conn, $_POST['id_username']);
    $password = ($_POST['password']);

    $query = "SELECT * FROM users WHERE id_username='$id_username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Simpan session
        $_SESSION['id_username'] = $row['id_username'];
        $_SESSION['nama'] = $row['nama'];

        // Login berhasil
        echo "
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Login Berhasil',
                    text: 'Selamat datang, " . $row['nama'] . "!',
                    showConfirmButton: false,
                    timer: 2000
                }).then(function() {
                    window.location = 'admin.php';
                });
            </script>
        </body>
        </html>
        ";
    } else {
        // Login gagal
        echo "
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal',
                    text: 'ID Username atau Password salah!',
                    confirmButtonColor: '#d33'
                }).then(function() {
                    window.location = 'login.php';
                });
            </script>
        </body>
        </html>
        ";
    }
}
