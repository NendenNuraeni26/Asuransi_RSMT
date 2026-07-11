<?php
include "komponen/koneksi.php"; // koneksi ke MySQL

// Ambil parameter pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Ambil parameter halaman
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit  = 10;
$offset = ($page - 1) * $limit;

// Hitung total data
$countQuery  = "SELECT COUNT(*) as total 
                FROM asuransi_nonbpjs 
                WHERE nama_asuransi LIKE '%$search%' 
                   OR syarat LIKE '%$search%'";
$totalData   = mysqli_fetch_assoc(mysqli_query($conn, $countQuery))['total'];
$totalPages  = ceil($totalData / $limit);

// Ambil data sesuai halaman & pencarian
$query = "SELECT * FROM asuransi_nonbpjs 
          WHERE nama_asuransi LIKE '%$search%' 
             OR syarat LIKE '%$search%' 
          LIMIT $limit OFFSET $offset";
$nonbpjs = mysqli_query($conn, $query);

// Jika request detail via AJAX
if (isset($_GET['detail'])) {
    $asuransi = mysqli_real_escape_string($conn, $_GET['detail']);
    $detailAsuransi = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM asuransi_nonbpjs WHERE nama_asuransi='$asuransi'")
    );

    if ($detailAsuransi) {
?>
        <div class="card mb-4 shadow-sm">

       <div class="card-header bg-primary text-white">
              Syarat Asuransi: 
            <span style="color: yellow; font-weight:bold;text-shadow: 1px 1px 2px black;"> 
            <strong> <?= htmlspecialchars($detailAsuransi['nama_asuransi']); ?> </strong>
            </span>
            </div>


            <div class="card-body">
                <?php $syaratList = explode(",", $detailAsuransi['syarat']); ?>
                <ul>
                    <?php foreach ($syaratList as $item): ?>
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
                    <th>No</th>
                    <th>Nama Asuransi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($nonbpjs) > 0): ?>
                    <?php $no = $offset + 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($nonbpjs)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <a href="#"
                                    class="fw-bold text-primary text-decoration-none detail-link"
                                    data-asuransi="<?= htmlspecialchars($row['nama_asuransi']); ?>">
                                    <?= htmlspecialchars($row['nama_asuransi']); ?>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2" class="text-muted">Data tidak ditemukan</td>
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
                    <h1 class="display-1 mb-0 animated slideInLeft">Non BPJS</h1>
                </div>
                <div class="col-lg-6 animated slideInRight">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center justify-content-lg-end mb-0">
                            <li class="breadcrumb-item"><a class="text-primary" href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a class="text-primary" href="login.php">Login</a></li>
                            <li class="breadcrumb-item text-secondary active" aria-current="page">Asuransi Non BPJS</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->


    <!-- NON BPJS Start -->
    <div class="container-fluid py-1">
        <div class="container py-5">
            <div class="row g-5">

                <!-- Kolom Tabel Full -->
                <div class="col-lg-12 wow fadeIn" data-wow-delay="0.5s">
                    <div class="container mt-4">

                        <!-- Form Pencarian -->
                        <form method="get" class="mb-3" id="formCari">
                            <div class="d-flex justify-content-end gap-2">
                                <input type="text" id="search" name="search"
                                    class="form-control"
                                    style="width: 350px;"
                                    placeholder="Cari nama asuransi..."
                                    value="<?= htmlspecialchars($search); ?>">
                                <button class="btn btn-primary" type="submit">Cari</button>
                                <a href="nonbpjs.php" class="btn btn-secondary">Reset</a>
                            </div>
                        </form>

                        <!-- Tempat detail asuransi -->
                        <div id="detail-asuransi"></div>

                        <!-- Tempat hasil tabel -->
                        <div id="tabel-data"></div>
                    </div>

                </div>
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
                    url: "nonbpjs.php",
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
            function loadDetail(asuransi) {
                $.ajax({
                    url: "nonbpjs.php",
                    type: "GET",
                    data: {
                        detail: asuransi
                    },
                    success: function(data) {
                        $("#detail-asuransi").html(data);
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

            // klik nama asuransi
            $(document).on("click", ".detail-link", function(e) {
                e.preventDefault();
                let asuransi = $(this).data("asuransi");
                loadDetail(asuransi);
            });

            // tombol tutup detail
            $(document).on("click", "#close-detail", function() {
                $("#detail-asuransi").html('');
            });

        });
    </script>

</body>

</html>
