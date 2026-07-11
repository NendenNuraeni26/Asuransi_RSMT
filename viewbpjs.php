<?php
include "komponen/koneksi.php"; // koneksi ke MySQL

// Ambil parameter pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Ambil parameter halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Hitung total data
$countQuery = "SELECT COUNT(*) as total FROM bpjs_asuransi 
               WHERE diagnosis LIKE ? OR keterangan LIKE ?";
$stmtCount = mysqli_prepare($conn, $countQuery);
$likeSearch = "%$search%";
mysqli_stmt_bind_param($stmtCount, "ss", $likeSearch, $likeSearch);
mysqli_stmt_execute($stmtCount);
$resultCount = mysqli_stmt_get_result($stmtCount);
$totalData = mysqli_fetch_assoc($resultCount)['total'];
$totalPages = ceil($totalData / $limit);

// Ambil data sesuai halaman & pencarian
$query = "SELECT * FROM bpjs_asuransi 
          WHERE diagnosis LIKE ? OR keterangan LIKE ? 
          ORDER BY id_bpjs ASC
          LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ssii", $likeSearch, $likeSearch, $limit, $offset);
mysqli_stmt_execute($stmt);
$bpjs = mysqli_stmt_get_result($stmt);

// Variabel detail
$detailDiagnosis = null;

// Jika klik diagnosis BPJS
if (isset($_GET['diagnosis'])) {
    $diagnosis = $_GET['diagnosis'];
    $stmtDetail = mysqli_prepare($conn, "SELECT * FROM bpjs_asuransi WHERE diagnosis=?");
    mysqli_stmt_bind_param($stmtDetail, "s", $diagnosis);
    mysqli_stmt_execute($stmtDetail);
    $detailDiagnosis = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtDetail));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    include "komponen/header2.php";
    ?>


    <style>
        /* Mengurangi jarak sel tabel */
        .table td,
        .table th {
            padding: 0.15rem 0.2rem;
            /* default Bootstrap biasanya 0.75rem 1.25rem */
            vertical-align: middle;
            /* pastikan teks tetap berada di tengah */
        }

        /* Jika ingin row header lebih rapat */
        .table thead th {
            padding: 0.2rem 0.3rem;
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
                    <div class="card shadow-lg border-0 rounded-2 overflow-hidden my-4">
                        <div class="card-body">
                            <div class="container">

                                <!-- Judul -->
                                <h2 class="mb-4 fw-bold text-center">Asuransi BPJS</h2>

                                <!-- Form Pencarian -->
                                <form method="get" class="mb-3" id="formCari">
                                    <div class="d-flex justify-content-end gap-2">
                                        <input type="text" id="search" name="search"
                                            class="form-control"
                                            style="width: 350px;"
                                            placeholder="Cari diagnosis atau keterangan..."
                                            value="<?= htmlspecialchars($search); ?>">
                                        <button class="btn btn-primary" type="submit">Cari</button>
                                        <a href="viewbpjs.php" class="btn btn-secondary">Reset</a>
                                    </div>
                                </form>

                                <!-- Detail Diagnosis BPJS -->
                                <?php if ($detailDiagnosis): ?>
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
                                            <a href="viewbpjs.php?search=<?= urlencode($search); ?>&page=<?= $page; ?>" class="btn btn-sm btn-secondary">Tutup</a>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- Container hasil pencarian -->
                                <div id="table-container">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped align-middle text-center">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th rowspan="2" class="text-center align-middle">No</th>
                                                    <th rowspan="2" class="text-center align-middle">Diagnosis</th>
                                                    <th colspan="3" class="text-center align-middle">Tarif</th>
                                                    <th rowspan="2" class="text-center align-middle">Keterangan</th>
                                                    <th rowspan="2" class="text-center align-middle">Aksi</th>
                                                </tr>
                                                <tr>
                                                    <th>Kelas 1</th>
                                                    <th>Kelas 2</th>
                                                    <th>Kelas 3</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (mysqli_num_rows($bpjs) > 0): ?>
                                                    <?php $no = $offset + 1;
                                                    while ($row = mysqli_fetch_assoc($bpjs)): ?>
                                                        <tr>
                                                            <td><?= $no++; ?></td>
                                                            <td>
                                                                <a href="viewbpjs.php?diagnosis=<?= urlencode($row['diagnosis']); ?>&search=<?= urlencode($search); ?>&page=<?= $page; ?>">
                                                                    <?= htmlspecialchars($row['diagnosis']); ?>
                                                                </a>
                                                            </td>
                                                            <td><?= number_format($row['tarif_k1'], 0, ',', '.'); ?></td>
                                                            <td><?= number_format($row['tarif_k2'], 0, ',', '.'); ?></td>
                                                            <td><?= number_format($row['tarif_k3'], 0, ',', '.'); ?></td>
                                                            <td><?= htmlspecialchars($row['keterangan']); ?></td>
                                                            <td class="text-center">
                                                                <div class="d-flex justify-content-center gap-2">
                                                                    <a href="updatebpjs.php?id=<?= htmlspecialchars($row['id_bpjs']); ?>"
                                                                        class="btn btn-sm btn-warning">
                                                                        Edit
                                                                    </a>
                                                                    <button class="btn btn-sm btn-danger btn-delete"
                                                                        data-id="<?= $row['id_bpjs']; ?>">
                                                                        Hapus
                                                                    </button>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                    <?php endwhile; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted">Data tidak ditemukan</td>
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
                                                    <a class="page-link" href="viewbpjs.php?search=<?= urlencode($search); ?>&page=<?= $page - 1; ?>">Previous</a>
                                                </li>
                                            <?php endif; ?>

                                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                                <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                                                    <a class="page-link" href="viewbpjs.php?search=<?= urlencode($search); ?>&page=<?= $i; ?>"><?= $i; ?></a>
                                                </li>
                                            <?php endfor; ?>

                                            <?php if ($page < $totalPages): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="viewbpjs.php?search=<?= urlencode($search); ?>&page=<?= $page + 1; ?>">Next</a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </nav>
                                </div>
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

            <!-- Hapus Data -->
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                document.querySelectorAll('.btn-delete').forEach(button => {
                    button.addEventListener('click', function() {
                        const id = this.getAttribute('data-id');
                        Swal.fire({
                            title: 'Yakin ingin hapus data?',
                            text: "Data yang dihapus tidak bisa dikembalikan!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Ya, hapus!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = 'aksiupdelbpjs.php?delete=' + id;
                            }
                        });
                    });
                });
            </script>

            <!-- Pencarian -->
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                // realtime search
                document.getElementById('search').addEventListener('keyup', function() {
                    const query = this.value;
                    fetch('viewbpjs.php?search=' + encodeURIComponent(query))
                        .then(res => res.text())
                        .then(html => {
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');
                            document.getElementById('table-container').innerHTML = doc.querySelector('#table-container').innerHTML;
                        });
                });

                // delete konfirmasi
                document.addEventListener('click', function(e) {
                    if (e.target.classList.contains('btn-delete')) {
                        const id = e.target.getAttribute('data-id');
                        Swal.fire({
                            title: 'Yakin ingin hapus data?',
                            text: "Data yang dihapus tidak bisa dikembalikan!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Ya, hapus!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = 'aksiupdelbpjs.php?delete=' + id;
                            }
                        });
                    }
                });
            </script>

</body>

</html>
