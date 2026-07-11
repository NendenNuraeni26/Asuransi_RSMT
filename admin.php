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

  <style>
    /* Hilangkan spinner di input number */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    input[type=number] {
      -moz-appearance: textfield;
      /* Hilangkan di Firefox */
    }
  </style>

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

                    <form action="aksibpjs.php" method="post">
                      <div class="mb-3">
                        <label for="diagnosis" class="form-label">Diagnosis</label>
                        <input type="text" name="diagnosis" id="diagnosis" class="form-control rounded-3"
                          placeholder="Contoh: Demam Berdarah" required>
                      </div>

                      <div class="mb-3">
                        <label for="detail_diagnosis" class="form-label">Detail Diagnosis</label>
                        <textarea name="detail_diagnosis" id="detail_diagnosis" class="form-control rounded-3" rows="3"
                          placeholder="Tambahkan detail diagnosis, pisahkan dengan koma jika lebih dari satu"></textarea>
                      </div>

                      <div class="row">
                        <div class="col-md-4 mb-3">
                          <label for="tarif_k1" class="form-label">Tarif Kelas 1</label>
                          <input type="number" name="tarif_k1" id="tarif_k1" class="form-control rounded-3"
                            placeholder="Rp." required>
                        </div>
                        <div class="col-md-4 mb-3">
                          <label for="tarif_k2" class="form-label">Tarif Kelas 2</label>
                          <input type="number" name="tarif_k2" id="tarif_k2" class="form-control rounded-3"
                            placeholder="Rp." required>
                        </div>
                        <div class="col-md-4 mb-3">
                          <label for="tarif_k3" class="form-label">Tarif Kelas 3</label>
                          <input type="number" name="tarif_k3" id="tarif_k3" class="form-control rounded-3"
                            placeholder="Rp." required>
                        </div>
                      </div>

                      <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control rounded-3" rows="2"
                          placeholder="Tambahkan keterangan tambahan (opsional)"></textarea>
                      </div>

                      <div class="text-center">
                        <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm">
                          Simpan
                        </button>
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



          <footer class="footer">
            <div class="container-fluid d-flex justify-content-between">
              <nav class="pull-left">
                <ul class="nav">
                  <li class="nav-item">
                    <a class="nav-link" href="http://www.themekita.com">
                      ThemeKita
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#"> Help </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#"> Licenses </a>
                  </li>
                </ul>
              </nav>
              <div class="copyright">
                2024, made with <i class="fa fa-heart heart text-danger"></i> by
                <a href="http://www.themekita.com">ThemeKita</a>
              </div>
              <div>
                Distributed by
                <a target="_blank" href="https://themewagon.com/">ThemeWagon</a>.
              </div>
            </div>
          </footer>
        </div>

        <!-- Custom template | don't include it in your project! -->
        <div class="custom-template">
          <div class="title">Settings</div>
          <div class="custom-content">
            <div class="switcher">
              <div class="switch-block">
                <h4>Logo Header</h4>
                <div class="btnSwitch">
                  <button type="button" class="selected changeLogoHeaderColor" data-color="dark"></button>
                  <button type="button" class="changeLogoHeaderColor" data-color="blue"></button>
                  <button type="button" class="changeLogoHeaderColor" data-color="purple"></button>
                  <button type="button" class="changeLogoHeaderColor" data-color="light-blue"></button>
                  <button type="button" class="changeLogoHeaderColor" data-color="green"></button>
                  <button type="button" class="changeLogoHeaderColor" data-color="orange"></button>
                  <button type="button" class="changeLogoHeaderColor" data-color="red"></button>
                  <button type="button" class="changeLogoHeaderColor" data-color="white"></button>
                  <br />
                  <button type="button" class="changeLogoHeaderColor" data-color="dark2"></button>
                  <button type="button" class="changeLogoHeaderColor" data-color="blue2"></button>
                  <button type="button" class="changeLogoHeaderColor" data-color="purple2"></button>
                  <button type="button" class="changeLogoHeaderColor" data-color="light-blue2"></button>
                  <button type="button" class="changeLogoHeaderColor" data-color="green2"></button>
                  <button type="button" class="changeLogoHeaderColor" data-color="orange2"></button>
                  <button type="button" class="changeLogoHeaderColor" data-color="red2"></button>
                </div>
              </div>
              <div class="switch-block">
                <h4>Navbar Header</h4>
                <div class="btnSwitch">
                  <button type="button" class="changeTopBarColor" data-color="dark"></button>
                  <button type="button" class="changeTopBarColor" data-color="blue"></button>
                  <button type="button" class="changeTopBarColor" data-color="purple"></button>
                  <button type="button" class="changeTopBarColor" data-color="light-blue"></button>
                  <button type="button" class="changeTopBarColor" data-color="green"></button>
                  <button type="button" class="changeTopBarColor" data-color="orange"></button>
                  <button type="button" class="changeTopBarColor" data-color="red"></button>
                  <button type="button" class="selected changeTopBarColor" data-color="white"></button>
                  <br />
                  <button type="button" class="changeTopBarColor" data-color="dark2"></button>
                  <button type="button" class="changeTopBarColor" data-color="blue2"></button>
                  <button type="button" class="changeTopBarColor" data-color="purple2"></button>
                  <button type="button" class="changeTopBarColor" data-color="light-blue2"></button>
                  <button type="button" class="changeTopBarColor" data-color="green2"></button>
                  <button type="button" class="changeTopBarColor" data-color="orange2"></button>
                  <button type="button" class="changeTopBarColor" data-color="red2"></button>
                </div>
              </div>
              <div class="switch-block">
                <h4>Sidebar</h4>
                <div class="btnSwitch">
                  <button type="button" class="changeSideBarColor" data-color="white"></button>
                  <button type="button" class="selected changeSideBarColor" data-color="dark"></button>
                  <button type="button" class="changeSideBarColor" data-color="dark2"></button>
                </div>
              </div>
            </div>
          </div>
          <div class="custom-toggle">
            <i class="icon-settings"></i>
          </div>
        </div>
        <!-- End Custom template -->
      </div>




      <!--   Core JS Files   -->
      <script src="assets/js/core/jquery-3.7.1.min.js"></script>
      <script src="assets/js/core/popper.min.js"></script>
      <script src="assets/js/core/bootstrap.min.js"></script>

      <!-- jQuery Scrollbar -->
      <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

      <!-- Chart JS -->
      <script src="assets/js/plugin/chart.js/chart.min.js"></script>

      <!-- jQuery Sparkline -->
      <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

      <!-- Chart Circle -->
      <script src="assets/js/plugin/chart-circle/circles.min.js"></script>

      <!-- Datatables -->
      <script src="assets/js/plugin/datatables/datatables.min.js"></script>

      <!-- Bootstrap Notify
      <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script> -->

      <!-- jQuery Vector Maps -->
      <script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
      <script src="assets/js/plugin/jsvectormap/world.js"></script>

      <!-- Sweet Alert -->
      <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

      <!-- Kaiadmin JS -->
      <script src="assets/js/kaiadmin.min.js"></script>

      <!-- Kaiadmin DEMO methods, don't include it in your project! -->
      <script src="assets/js/setting-demo.js"></script>
      <script src="assets/js/demo.js"></script>
      <script>
        $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
          type: "line",
          height: "70",
          width: "100%",
          lineWidth: "2",
          lineColor: "#177dff",
          fillColor: "rgba(23, 125, 255, 0.14)",
        });

        $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
          type: "line",
          height: "70",
          width: "100%",
          lineWidth: "2",
          lineColor: "#f3545d",
          fillColor: "rgba(243, 84, 93, .14)",
        });

        $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
          type: "line",
          height: "70",
          width: "100%",
          lineWidth: "2",
          lineColor: "#ffa534",
          fillColor: "rgba(255, 165, 52, .14)",
        });
      </script>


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

      <!-- Batas Keterangan Hanya bisa 110-->
      <script>
        document.addEventListener("DOMContentLoaded", function() {
          const form = document.querySelector("form");
          const keterangan = document.getElementById("keterangan");

          form.addEventListener("submit", function(e) {
            const maxLength = 110;
            const text = keterangan.value.trim();

            if (text.length > maxLength) {
              e.preventDefault(); // hentikan pengiriman form
              Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: `Keterangan tidak boleh lebih dari ${maxLength} karakter. Saat ini: ${text.length}`,
                confirmButtonText: 'OK'
              });
            }
          });

          // Tambahkan indikator jumlah karakter
          const counter = document.createElement('small');
          counter.classList.add('text-muted', 'd-block', 'mt-1');
          keterangan.parentNode.appendChild(counter);

          keterangan.addEventListener('input', function() {
            const length = keterangan.value.length;
            counter.textContent = `${length}/110 karakter`;

            if (length > 110) {
              counter.classList.add('text-danger');
            } else {
              counter.classList.remove('text-danger');
            }
          });
        });
      </script>


</body>

</html>