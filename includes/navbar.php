<nav class="navbar-custom">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <button class="btn btn-link d-md-none" id="sidebarToggle">
                <i class="bi bi-list fs-4"></i>
            </button>
            <h4 class="d-inline-block ms-2">
                <?php 
                $current_module = basename(dirname($_SERVER['PHP_SELF']));
                $module_names = [
                    'dashboard' => 'Dashboard',
                    'mahasiswa' => 'Data Mahasiswa',
                    'kriteria' => 'Data Kriteria',
                    'rule' => 'Rule Fuzzy',
                    'perhitungan' => 'Proses Perhitungan',
                    'hasil' => 'Hasil Seleksi',
                    'laporan' => 'Laporan PDF'
                ];
                echo $module_names[$current_module] ?? 'Sistem Beasiswa';
                ?>
            </h4>
        </div>
        <div class="d-flex align-items-center">
            <span class="me-3">
                <i class="bi bi-person-circle"></i> 
                <?= $_SESSION['username'] ?? 'Admin' ?>
            </span>
            <a href="../logout.php" class="btn btn-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</nav>

<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('active');
    });
</script>