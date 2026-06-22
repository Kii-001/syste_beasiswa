<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

$stmt = $pdo->query("
    SELECT m.nim, m.nama, h.nilai_fuzzy, h.ranking, h.status 
    FROM hasil_perhitungan h 
    JOIN mahasiswa m ON h.mahasiswa_id = m.id 
    ORDER BY h.ranking ASC
");
$results = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Seleksi - Sistem Beasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <?php include '../../includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include '../../includes/navbar.php'; ?>
        
        <div class="container-fluid">
            <div class="card fade-in">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5><i class="bi bi-trophy"></i> Hasil Seleksi Penerima Beasiswa</h5>
                    <a href="../laporan/" class="btn btn-danger btn-sm">
                        <i class="bi bi-file-pdf"></i> Cetak PDF
                    </a>
                </div>
                <div class="card-body">
                    <?php if (empty($results)): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> Belum ada hasil perhitungan. 
                        <a href="../perhitungan/" class="alert-link">Lakukan perhitungan terlebih dahulu</a>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover" id="hasilTable">
                            <thead>
                                <tr>
                                    <th>Ranking</th>
                                    <th>NIM</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>Nilai Fuzzy</th>
                                    <th>Status</th>
                                    <th>Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($results as $row): ?>
                                <tr>
                                    <td>
                                        <?php if ($row['ranking'] <= 3): ?>
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-trophy"></i> <?= $row['ranking'] ?>
                                        </span>
                                        <?php else: ?>
                                        <?= $row['ranking'] ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $row['nim'] ?></td>
                                    <td><?= $row['nama'] ?></td>
                                    <td><?= number_format($row['nilai_fuzzy'], 4) ?></td>
                                    <td>
                                        <span class="badge <?= $row['status'] == 'Layak Menerima Beasiswa' ? 'bg-success' : 'bg-danger' ?>">
                                            <?= $row['status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="../perhitungan/detail.php?id=<?= $row['nim'] ?>" class="btn btn-sm btn-info text-white">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#hasilTable').DataTable({
                order: [[0, 'asc']],
                pageLength: 25,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                }
            });
        });
    </script>
</body>
</html>