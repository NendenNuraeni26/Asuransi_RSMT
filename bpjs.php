<?php
include "komponen/koneksi.php"; // koneksi ke MySQL

// Ambil parameter pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Ambil parameter halaman
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit  = 10; // tampilkan 10 data per halaman
$offset = ($page - 1) * $limit;

// Hitung total data
$countQuery  = "SELECT COUNT(*) as total 
                FROM bpjs_asuransi 
                WHERE diagnosis LIKE '%$search%' 
                   OR keterangan LIKE '%$search%'";
$totalData   = mysqli_fetch_assoc(mysqli_query($conn, $countQuery))['total'];
$totalPages  = ceil($totalData / $limit);

// Ambil data sesuai halaman & pencarian
$query = "SELECT * FROM bpjs_asuransi 
          WHERE diagnosis LIKE '%$search%' 
             OR keterangan LIKE '%$search%' 
          LIMIT $limit OFFSET $offset";
$bpjs = mysqli_query($conn, $query);

// Jika request detail diagnosis via AJAX
if (isset($_GET['detail'])) {
    $diagnosis = $_GET['detail'];
    $detailDiagnosis = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM bpjs_asuransi WHERE diagnosis='" . mysqli_real_escape_string($conn, $diagnosis) . "'")
    );

    if ($detailDiagnosis) {
?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
               Detail Diagnosis: 
            <span style="color: yellow; font-weight:bold;text-shadow: 1px 1px 2px black;"> 
            <strong> <?= htmlspecialchars($detailDiagnosis['diagnosis']); ?> </strong>
            </span>
            </div>

            <div class="card-body">
                <?php $detailList = explode(",", $detailDiagnosis['detail_diagnosis']); ?>
                <ul>
                    <?php foreach ($detailList as $item): ?>
                        <li><?= htmlspecialchars(trim($item)); ?></li>
                    <?php endforeach; ?>
                </ul>
                <button class="btn btn-sm btn-secondary" id="close-detail">Tutup</button>
            </div>
        </div>
    <?php
    } else {
        echo "<div class='alert alert-warning'>Detail tidak ditemukan.</div>";
    }
    exit;
}

// Jika request AJAX untuk tabel
if (isset($_GET['ajax'])) {
    ob_start();
    ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th rowspan="2" class="align-middle">No</th>
                    <th rowspan="2" class="align-middle">Diagnosis</th>
                    <th colspan="3" class="align-middle">Tarif</th>
                    <th rowspan="2" class="align-middle">Keterangan</th>
                </tr>
                <tr>
                    <th>Kelas 1</th>
                    <th>Kelas 2</th>
                    <th>Kelas 3</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($bpjs) > 0): ?>
                    <?php $no = $offset + 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($bpjs)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <a href="#" class="fw-bold text-primary text-decoration-none detail-link"
                                    data-diagnosis="<?= htmlspecialchars($row['diagnosis']); ?>">
                                    <?= htmlspecialchars($row['diagnosis']); ?>
                                </a>
                            </td>
                            <td><?= number_format($row['tarif_k1'], 0, ',', '.'); ?></td>
                            <td><?= number_format($row['tarif_k2'], 0, ',', '.'); ?></td>
                            <td><?= number_format($row['tarif_k3'], 0, ',', '.'); ?></td>
                            <td><?= htmlspecialchars($row['keterangan']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-muted">Data tidak ditemukan</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <nav>
        <ul class="pagination justify-content-center">
            <?php if ($page > 1): ?>
                <li class="page-item">
                    <a href="#" class="page-link page-link-ajax" data-page="<?= $page - 1; ?>">Previous</a>
                </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                    <a href="#" class="page-link page-link-ajax" data-page="<?= $i; ?>"><?= $i; ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <li class="page-item">
                    <a href="#" class="page-link page-link-ajax" data-page="<?= $page + 1; ?>">Next</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
<?php
    echo ob_get_clean();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    include "komponen/header.php";
    ?>
    <style>
        /* Biar kolom tertentu rata tengah */
        .text-center-col {
            text-align: center;
            vertical-align: middle;
        }

        /* Kolom angka (tarif) lebih bagus rata kanan */
        .text-right-col {
            text-align: right;
            vertical-align: middle;
        }
    </style>
</head>

<body>
    <!-- Spinner Start -->
    <?php
    include "komponen/spinner.php";
    ?>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <?php
    include "komponen/navbar.php";
    ?>
    <!-- Navbar End -->


    <!-- Hero Start -->
    <div class="container-fluid pb-5 bg-primary hero-header">
        <div class="container py-5">
            <div class="row g-3 align-items-center">
                <div class="col-lg-6 text-center text-lg-start">
                    <h1 class="display-1 mb-0 animated slideInLeft">Asuransi BPJS</h1>
                </div>
                <div class="col-lg-6 animated slideInRight">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center justify-content-lg-end mb-0">
                            <li class="breadcrumb-item"><a class="text-primary" href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a class="text-primary" href="login.php">Login</a></li>
                            <li class="breadcrumb-item text-secondary active" aria-current="page">Asuransi BPJS</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->


    <!-- BPJS Start -->
    <div class="container-fluid py-1">
        <div class="container py-5">
            <div class="row g-5">

                <!-- Kolom Tabel -->
                <div class="container mt-4">

                    <!-- Form Pencarian -->
                    <form method="get" class="mb-3" id="formCari">
                        <div class="d-flex justify-content-end gap-2">
                            <input type="text" id="search" name="search"
                                class="form-control"
                                style="width: 350px;"
                                placeholder="Cari diagnosis atau keterangan..."
                                value="<?= htmlspecialchars($search); ?>">
                            <button class="btn btn-primary" type="submit">Cari</button>
                            <a href="bpjs.php" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>


                    <!-- Tempat detail diagnosis -->
                    <div id="detail-diagnosis"></div>

                    <!-- Tempat hasil tabel -->
                    <div id="tabel-data"></div>
                </div>


                </nav>

            </div>

        </div>
    </div>
    </div>

    <!-- NON BPJS End -->




    <!-- Footer Start -->
    <?php
    include "komponen/footer.php";
    ?>
    <!-- Footer End -->


    <!-- JavaScript Libraries -->
    <?php
    include "komponen/js.php";
    ?>

    <script>
        $(document).ready(function() {

            // fungsi load data tabel
            function loadData(search = '', page = 1) {
                $.ajax({
                    url: "bpjs.php",
                    type: "GET",
                    data: {
                        search: search,
                        page: page,
                        ajax: 1
                    },
                    success: function(data) {
                        $("#tabel-data").html(data);
                    }
                });
            }

            // fungsi load detail
            function loadDetail(diagnosis) {
                $.ajax({
                    url: "bpjs.php",
                    type: "GET",
                    data: {
                        detail: diagnosis
                    },
                    success: function(data) {
                        $("#detail-diagnosis").html(data);
                    }
                });
            }

            // load pertama kali
            loadData();

            // pencarian realtime
            $("#search").on("keyup", function() {
                let keyword = $(this).val();
                loadData(keyword, 1);
            });

            // pencarian via submit
            $("#formCari").on("submit", function(e) {
                e.preventDefault();
                let keyword = $("#search").val();
                loadData(keyword, 1);
            });

            // pagination
            $(document).on("click", ".page-link-ajax", function(e) {
                e.preventDefault();
                let page = $(this).data("page");
                let keyword = $("#search").val();
                loadData(keyword, page);
            });

            // klik diagnosis
            $(document).on("click", ".detail-link", function(e) {
                e.preventDefault();
                let diagnosis = $(this).data("diagnosis");
                loadDetail(diagnosis);
            });

            // tombol tutup detail
            $(document).on("click", "#close-detail", function() {
                $("#detail-diagnosis").html('');
            });

        });
    </script>
</body>

</html>
