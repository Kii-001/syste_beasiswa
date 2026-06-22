<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

// Get list of students
$stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY id");
$mahasiswa = $stmt->fetchAll();

// Check if calculation exists
$stmt = $pdo->query("SELECT COUNT(*) as total FROM hasil_perhitungan");
$has_result = $stmt->fetch()['total'] > 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Perhitungan - Sistem Beasiswa</title>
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
                <div class="card-header">
                    <h5><i class="bi bi-calculator"></i> Proses Perhitungan Fuzzy Tsukamoto</h5>
                </div>
                <div class="card-body">
                    <?php if ($has_result): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Perhitungan sudah dilakukan. 
                        <a href="../hasil/" class="alert-link">Lihat Hasil Seleksi</a>
                    </div>
                    <?php endif; ?>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>IPK</th>
                                    <th>Penghasilan</th>
                                    <th>Tanggungan</th>
                                    <th>Prestasi</th>
                                    <th>Organisasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($mahasiswa as $index => $row): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= $row['nim'] ?></td>
                                    <td><?= $row['nama'] ?></td>
                                    <td><?= number_format($row['ipk'], 2) ?></td>
                                    <td>Rp <?= number_format($row['penghasilan'], 0, ',', '.') ?></td>
                                    <td><?= $row['tanggungan'] ?></td>
                                    <td><span class="badge bg-info"><?= $row['prestasi'] ?></span></td>
                                    <td><span class="badge bg-warning"><?= $row['organisasi'] ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-3">
                        <a href="proses.php" class="btn btn-primary" onclick="return confirm('Proses perhitungan akan memakan waktu. Lanjutkan?')">
                            <i class="bi bi-play-circle"></i> Proses Perhitungan
                        </a>
                        <?php if ($has_result): ?>
                        <a href="../hasil/" class="btn btn-success">
                            <i class="bi bi-eye"></i> Lihat Hasil
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>