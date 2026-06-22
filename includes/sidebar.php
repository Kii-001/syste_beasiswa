<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_module = basename(dirname($_SERVER['PHP_SELF']));
?>
<div class="sidebar">
    <div class="sidebar-header">
        <h4>Beasiswa System</h4>
        <p>Fuzzy Tsukamoto</p>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?= ($current_module == 'dashboard') ? 'active' : '' ?>" href="../dashboard/">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($current_module == 'mahasiswa') ? 'active' : '' ?>" href="../mahasiswa/">
                <i class="bi bi-people"></i> Data Mahasiswa
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($current_module == 'kriteria') ? 'active' : '' ?>" href="../kriteria/">
                <i class="bi bi-list-check"></i> Data Kriteria
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($current_module == 'rule') ? 'active' : '' ?>" href="../rule/">
                <i class="bi bi-rule"></i> Rule Fuzzy
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($current_module == 'perhitungan') ? 'active' : '' ?>" href="../perhitungan/">
                <i class="bi bi-calculator"></i> Proses Perhitungan
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($current_module == 'hasil') ? 'active' : '' ?>" href="../hasil/">
                <i class="bi bi-trophy"></i> Hasil Seleksi
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($current_module == 'laporan') ? 'active' : '' ?>" href="../laporan/">
                <i class="bi bi-file-pdf"></i> Laporan PDF
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="../logout.php">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </li>
    </ul>
</div>