<?php
session_start(); // mulai session

// Cek apakah user sudah login
if (!isset($_SESSION['id_username'])) {
  // jika belum login, redirect ke halaman login
  header("Location: login.php");
  exit;
}

include "komponen/koneksi.php";
if (!isset($_GET['id'])) {
  header("Location: viewbpjs.php");
  exit;
}
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bpjs_asuransi WHERE id_bpjs='$id'"));
if (!$data) {
  header("Location: viewbpjs.php");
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

                    <form action="aksiupdelbpjs.php" method="post">
                      <!-- kirim id_bpjs -->
                      <input type="hidden" name="id_bpjs" value="<?= $data['id_bpjs']; ?>">

                      <div class="mb-3">
                        <label class="form-label">Diagnosis</label>
                        <input type="text" name="diagnosis" class="form-control"
                          value="<?= htmlspecialchars($data['diagnosis']); ?>" required>
                      </div>

                      <div class="mb-3">
                        <label class="form-label">Detail Diagnosis</label>
                        <textarea name="detail_diagnosis" class="form-control" rows="3"><?= htmlspecialchars($data['detail_diagnosis']); ?></textarea>
                      </div>

                      <div class="row">
                        <div class="col-md-4 mb-3">
                          <label class="form-label">Tarif Kelas 1</label>
                          <input type="number" step="0.01" name="tarif_k1" class="form-control"
                            value="<?= $data['tarif_k1']; ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                          <label class="form-label">Tarif Kelas 2</label>
                          <input type="number" step="0.01" name="tarif_k2" class="form-control"
                            value="<?= $data['tarif_k2']; ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                          <label class="form-label">Tarif Kelas 3</label>
                          <input type="number" step="0.01" name="tarif_k3" class="form-control"
                            value="<?= $data['tarif_k3']; ?>" required>
                        </div>
                      </div>

                      <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2"><?= htmlspecialchars($data['keterangan']); ?></textarea>
                      </div>

                      <div class="text-center">
                        <button type="submit" name="update" class="btn btn-success px-4">Update</button>
                      </div>
                    </form>

                  </div>
                </div>
              </div>

              <!-- Kolom Kanan (Gambar) -->
              <div class="col-md-5 d-none d-md-block p-0">
                <img src="img/asuransi.jpg" alt="Ilustrasi BPJS" class="img-fluid h-100 w-100 object-fit-cover"
                  style="border-top-right-radius: 20px; border-bottom-right-radius: 20px;">
              </div>

            </div>
          </div>
          <!-- End Kontainer Besar -->

          <!-- Footer -->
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