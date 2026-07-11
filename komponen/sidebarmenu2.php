<div class="sidebar-wrapper scrollbar scrollbar-inner">
    <div class="sidebar-content">
        <ul class="nav nav-secondary">

            <li class="nav-item">
                <a href="#forms" aria-expanded="true">
                    <i class="fas fa-pen-square"></i>
                    <p>Input Data</p>
                </a>
                <div class="collapse show" id="forms">
                    <ul class="nav nav-collapse">
                        <li>
                            <a href="formbpjs.php">
                                <span class="sub-item">Input BPJS</span>
                            </a>
                        </li>
                        <li>
                            <a href="formnonbpjs.php">
                                <span class="sub-item">Input Non BPJS</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a href="#tables" aria-expanded="true">
                    <i class="fas fa-table"></i>
                    <p>Data</p>
                </a>
                <div class="collapse show" id="tables">
                    <ul class="nav nav-collapse">
                        <li>
                            <a href="viewbpjs.php">
                                <span class="sub-item">Asuransi BPJS</span>
                            </a>
                        </li>
                        <li>
                            <a href="viewnonbpjs.php">
                                <span class="sub-item">Asuransi Non BPJS</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Tombol Logout -->
            <li class="nav-item">
                <a href="#" id="btn-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <p>Logout</p>
                </a>
            </li>

        </ul>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const logoutBtn = document.getElementById('btn-logout');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Anda akan keluar dari sistem!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "aksilogout.php";
                    }
                });
            });
        }
    });
</script>