<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

// Get data for report
$stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY id");
$mahasiswa = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM kriteria ORDER BY id");
$kriteria = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM rule_fuzzy ORDER BY id");
$rules = $stmt->fetchAll();

$stmt = $pdo->query("
    SELECT m.nim, m.nama, h.nilai_fuzzy, h.ranking, h.status 
    FROM hasil_perhitungan h 
    JOIN mahasiswa m ON h.mahasiswa_id = m.id 
    ORDER BY h.ranking ASC
");
$results = $stmt->fetchAll();

// Generate PDF
require_once '../../includes/header.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Sistem Beasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <?php include '../../includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include '../../includes/navbar.php'; ?>
        
        <div class="container-fluid">
            <div class="card fade-in">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5><i class="bi bi-file-pdf"></i> Laporan PDF</h5>
                    <button onclick="window.print()" class="btn btn-danger">
                        <i class="bi bi-printer"></i> Cetak PDF
                    </button>
                </div>
                <div class="card-body" id="laporan-content">
                    <!-- Report Content -->
                    <div class="text-center mb-4">
                        <h3>INSTITUT TEKNOLOGI DAN BISNIS INDONESIA</h3>
                        <h5>LAPORAN HASIL SELEKSI PENERIMA BEASISWA</h5>
                        <p>Metode Fuzzy Tsukamoto</p>
                        <p>Tanggal Cetak: <?= date('d F Y H:i:s') ?></p>
                        <p>Admin: <?= $_SESSION['username'] ?></p>
                        <hr>
                    </div>
                    
                    <h6>A. Data Mahasiswa</h6>
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Prodi</th>
                                <th>IPK</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mahasiswa as $index => $row): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= $row['nim'] ?></td>
                                <td><?= $row['nama'] ?></td>
                                <td><?= $row['prodi'] ?></td>
                                <td><?= number_format($row['ipk'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <h6>B. Data Kriteria</h6>
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Kode</th>
                                <th>Nama Kriteria</th>
                                <th>Tipe</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kriteria as $index => $row): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= $row['kode'] ?></td>
                                <td><?= $row['nama_kriteria'] ?></td>
                                <td><?= $row['tipe'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <h6>C. Rule Fuzzy</h6>
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Rule Antecedent</th>
                                <th>Hasil</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rules as $index => $row): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= $row['rule_antecedent'] ?></td>
                                <td><?= $row['hasil'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <h6>D. Hasil Perhitungan & Ranking</h6>
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Ranking</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Nilai Fuzzy</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $row): ?>
                            <tr>
                                <td><?= $row['ranking'] ?></td>
                                <td><?= $row['nim'] ?></td>
                                <td><?= $row['nama'] ?></td>
                                <td><?= number_format($row['nilai_fuzzy'], 4) ?></td>
                                <td><?= $row['status'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($results)): ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada hasil perhitungan</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    
                    <div class="text-center mt-4">
                        <p>Dicetak oleh: <?= $_SESSION['username'] ?></p>
                        <p>Halaman ini merupakan laporan resmi dari Sistem Pendukung Keputusan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        @media print {
            .sidebar, .navbar-custom, .btn, .card-header .btn {
                display: none !important;
            }
            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
            .card-body {
                padding: 0 !important;
            }
            #laporan-content {
                padding: 20px;
            }
        }
    </style>
</body>
</html>