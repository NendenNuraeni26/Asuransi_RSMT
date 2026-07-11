<?php
session_start(); // mulai session

// Cek apakah user sudah login
if (!isset($_SESSION['id_username'])) {
    // jika belum login, redirect ke halaman login
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    include "komponen/header2.php";
    ?>
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" data-background-color="dark">
            <div class="sidebar-logo">

                <?php
                include "komponen/sidebar2.php";
                ?>

            </div>

            <?php
            include "komponen/sidebarmenu2.php";
            ?>

        </div>
        <!-- End Sidebar -->

        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <!-- Logo Header -->
                    <div class="logo-header" data-background-color="dark">
                        <a href="index.php" class="logo">
                            <img src="img/Logors.png" alt="navbar brand" class="navbar-brand" height="20" />
                        </a>
                        <div class="nav-toggle">
                            <button class="btn btn-toggle toggle-sidebar">
                                <i class="gg-menu-right"></i>
                            </button>
                            <button class="btn btn-toggle sidenav-toggler">
                                <i class="gg-menu-left"></i>
                            </button>
                        </div>
                        <button class="topbar-toggler more">
                            <i class="gg-more-vertical-alt"></i>
                        </button>
                    </div>
                    <!-- End Logo Header -->
                </div>


                <!-- Navbar Header -->
                <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
                    <div class="container-fluid">

                        <!-- Judul / Logo Navbar -->
                        <a class="navbar-brand fw-bold" href="#">Admin Dashboard</a>

                        <!-- Tanggal & Waktu di kanan -->
                        <div class="ms-auto text-dark fw-semibold" id="datetime" style="font-size: 0.9rem;"></div>

                    </div>
                </nav>
                <!-- End Navbar -->
            </div>

            <div class="container">
                <div class="page-inner">

                    <!-- konten di sini -->

                    <!-- Kontainer Besar -->
                    <div class="card shadow-lg border-0 rounded-2 overflow-hidden">
                        <div class="row g-0 align-items-center">

                            <!-- Judul & Deskripsi -->
                            <div class="col-12 text-center py-4">
                                <h1 class="fw-bold" style="font-size: 2rem; color: #2c3e50;">
                                    Form Tambah Asuransi BPJS
                                </h1>
                                <p class="text-muted mb-3">
                                    Silakan lengkapi form berikut untuk menambahkan data baru
                                </p>
                                <hr style="width: 60px; margin: 0 auto; border: 2px solid #3498db; border-radius: 5px;">
                            </div>

                            <!-- Kolom Kiri (Form) -->
                            <div class="col-md-7 d-flex justify-content-end p-4">
                                <div class="card shadow-sm border-0 px-4 py-4"
                                    style="background-color: #eff1f6; border-radius: 20px; width: 100%; max-width: 500px;">
                                    <div class="card-body">
                                        <h4 class="mb-4 text-center fw-bold text-dark">Tambah Asuransi BPJS</h4>

                                        <form action="aksinonbpjs.php" method="post">
                                            <div class="mb-3">
                                                <label for="nama_asuransi" class="form-label">Nama Asuransi</label>
                                                <input type="text" name="nama_asuransi" id="nama_asuransi" class="form-control"
                                                    placeholder="Contoh: Asuransi Sehat Sentosa" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="syarat" class="form-label">Syarat</label>
                                                <textarea name="syarat" id="syarat" class="form-control" rows="3"
                                                    placeholder="Pisahkan syarat dengan koma (,)"></textarea>
                                            </div>

                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary px-4">Simpan</button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>

                            <!-- Kolom Kanan (Gambar) -->
                            <div class="col-md-5 d-none d-md-block p-0">
                                <img src="img/asuransi5.jpg" alt="Ilustrasi BPJS" class="img-fluid h-100 w-100 object-fit-cover"
                                    style="border-top-right-radius: 20px; border-bottom-right-radius: 20px;">
                            </div>

                        </div>
                    </div>
                    <!-- End Kontainer Besar -->

                    <?php
                    include "komponen/footer2.php";
                    ?>


                </div>

                <!-- Custom template | don't include it in your project! -->
                <?php
                include "komponen/costumtemplate2.php";
                ?>
                <!-- End Custom template -->
            </div>



            <!--   Core JS Files   -->
            <?php
            include "komponen/js2.php";
            ?>


            <!-- Tanggal -->
            <!-- Script untuk menampilkan tanggal & waktu -->
            <script>
                function updateDateTime() {
                    const now = new Date();
                    const options = {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    };
                    const date = now.toLocaleDateString('id-ID', options);
                    const time = now.toLocaleTimeString('id-ID', {
                        hour12: false
                    });
                    document.getElementById('datetime').textContent = `${date} | ${time}`;
                }
                // update setiap 1 detik
                setInterval(updateDateTime, 1000);
                updateDateTime();
            </script>

</body>

</html>