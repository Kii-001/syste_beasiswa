<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as total FROM mahasiswa");
$total_mahasiswa = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM kriteria");
$total_kriteria = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM rule_fuzzy");
$total_rule = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM hasil_perhitungan WHERE status = 'Layak Menerima Beasiswa'");
$total_layak = $stmt->fetch()['total'];

// Get top 10 ranking
$stmt = $pdo->query("
    SELECT m.nim, m.nama, h.nilai_fuzzy, h.ranking, h.status 
    FROM hasil_perhitungan h 
    JOIN mahasiswa m ON h.mahasiswa_id = m.id 
    ORDER BY h.ranking ASC 
    LIMIT 10
");
$top_ranking = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Beasiswa Fuzzy Tsukamoto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include '../../includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include '../../includes/navbar.php'; ?>
        
        <div class="container-fluid">
            <div class="row fade-in">
                <!-- Statistics Cards -->
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="label">Total Mahasiswa</div>
                                <div class="number"><?= $total_mahasiswa ?></div>
                            </div>
                            <div class="icon"><i class="bi bi-people"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="label">Total Kriteria</div>
                                <div class="number"><?= $total_kriteria ?></div>
                            </div>
                            <div class="icon"><i class="bi bi-list-check"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="label">Total Rule</div>
                                <div class="number"><?= $total_rule ?></div>
                            </div>
                            <div class="icon"><i class="bi bi-rule"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card green">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="label">Mahasiswa Layak</div>
                                <div class="number"><?= $total_layak ?></div>
                            </div>
                            <div class="icon"><i class="bi bi-trophy"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <!-- Chart -->
                <div class="col-md-8">
                    <div class="chart-container">
                        <h5><i class="bi bi-graph-up"></i> Grafik Hasil Seleksi</h5>
                        <canvas id="hasilChart" height="250"></canvas>
                    </div>
                </div>
                
                <!-- Top 10 Ranking -->
                <div class="col-md-4">
                    <div class="chart-container">
                        <h5><i class="bi bi-trophy"></i> Top 10 Ranking</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>NIM</th>
                                        <th>Nama</th>
                                        <th>Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($top_ranking as $index => $row): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= $row['nim'] ?></td>
                                        <td><?= $row['nama'] ?></td>
                                        <td><?= number_format($row['nilai_fuzzy'], 4) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($top_ranking)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Belum ada data perhitungan</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Chart.js Configuration
        fetch('get_chart_data.php')
            .then(response => response.json())
            .then(data => {
                const ctx = document.getElementById('hasilChart').getContext('2d');
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Layak', 'Tidak Layak'],
                        datasets: [{
                            data: [data.layak, data.tidak_layak],
                            backgroundColor: ['#198754', '#dc3545'],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            });
    </script>
</body>
</html>