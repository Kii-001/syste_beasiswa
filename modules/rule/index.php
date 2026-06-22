<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

$stmt = $pdo->query("SELECT * FROM rule_fuzzy ORDER BY id");
$rules = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rule Fuzzy - Sistem Beasiswa</title>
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
                    <h5><i class="bi bi-rule"></i> Rule Fuzzy</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">
                        <i class="bi bi-plus"></i> Tambah Rule
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Rule Antecedent</th>
                                    <th>Hasil</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rules as $index => $row): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= $row['rule_antecedent'] ?></td>
                                    <td><span class="badge <?= $row['hasil'] == 'Layak' ? 'bg-success' : 'bg-danger' ?>"><?= $row['hasil'] ?></span></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" onclick="editData(<?= $row['id'] ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="hapusData(<?= $row['id'] ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Tambah -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="tambah.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Rule Fuzzy</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Rule Antecedent *</label>
                            <textarea name="rule_antecedent" class="form-control" rows="3" placeholder="Contoh: IF IPK Tinggi AND Penghasilan Rendah AND Tanggungan Banyak" required></textarea>
                            <small class="text-muted">Gunakan format: IF [kondisi] AND [kondisi] ...</small>
                        </div>
                        <div class="mb-3">
                            <label>Hasil *</label>
                            <select name="hasil" class="form-control" required>
                                <option value="Layak">Layak</option>
                                <option value="Tidak Layak">Tidak Layak</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editData(id) {
            window.location.href = `edit.php?id=${id}`;
        }
        
        function hapusData(id) {
            if (confirm('Apakah Anda yakin ingin menghapus rule ini?')) {
                window.location.href = `hapus.php?id=${id}`;
            }
        }
    </script>
</body>
</html>