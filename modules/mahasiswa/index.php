<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = '';
if ($search) {
    $where = "WHERE nim LIKE '%$search%' OR nama LIKE '%$search%' OR prodi LIKE '%$search%'";
}

// Get total records
$stmt = $pdo->query("SELECT COUNT(*) as total FROM mahasiswa $where");
$total_records = $stmt->fetch()['total'];
$total_pages = ceil($total_records / $limit);

// Get data
$query = "SELECT * FROM mahasiswa $where ORDER BY id DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->query($query);
$mahasiswa = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Sistem Beasiswa</title>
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
                    <h5><i class="bi bi-people"></i> Data Mahasiswa</h5>
                    <div>
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                            <i class="bi bi-upload"></i> Import Excel
                        </button>
                        <a href="export.php" class="btn btn-info btn-sm text-white">
                            <i class="bi bi-download"></i> Export Excel
                        </a>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">
                            <i class="bi bi-plus"></i> Tambah
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Search -->
                    <form method="GET" class="mb-3">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari NIM, Nama, atau Prodi..." value="<?= htmlspecialchars($search) ?>">
                            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                            <?php if ($search): ?>
                            <a href="index.php" class="btn btn-secondary">Reset</a>
                            <?php endif; ?>
                        </div>
                    </form>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Prodi</th>
                                    <th>Semester</th>
                                    <th>IPK</th>
                                    <th>Penghasilan</th>
                                    <th>Tanggungan</th>
                                    <th>Prestasi</th>
                                    <th>Organisasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($mahasiswa)): ?>
                                <tr>
                                    <td colspan="11" class="text-center">Tidak ada data mahasiswa</td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($mahasiswa as $index => $row): ?>
                                <tr>
                                    <td><?= $offset + $index + 1 ?></td>
                                    <td><?= $row['nim'] ?></td>
                                    <td><?= $row['nama'] ?></td>
                                    <td><?= $row['prodi'] ?></td>
                                    <td><?= $row['semester'] ?></td>
                                    <td><?= number_format($row['ipk'], 2) ?></td>
                                    <td>Rp <?= number_format($row['penghasilan'], 0, ',', '.') ?></td>
                                    <td><?= $row['tanggungan'] ?></td>
                                    <td><span class="badge bg-info"><?= $row['prestasi'] ?></span></td>
                                    <td><span class="badge bg-warning"><?= $row['organisasi'] ?></span></td>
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
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <nav>
                        <ul class="pagination">
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                            </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                    <?php endif; ?>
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
                        <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Mahasiswa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>NIM *</label>
                                <input type="text" name="nim" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Nama Mahasiswa *</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Program Studi *</label>
                                <select name="prodi" class="form-control" required>
                                    <option value="">Pilih Prodi</option>
                                    <option value="Teknik Informatika">Teknik Informatika</option>
                                    <option value="Sistem Informasi">Sistem Informasi</option>
                                    <option value="Manajemen Informatika">Manajemen Informatika</option>
                                    <option value="Teknik Komputer">Teknik Komputer</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Semester *</label>
                                <input type="number" name="semester" class="form-control" min="1" max="14" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>IPK *</label>
                                <input type="number" name="ipk" class="form-control" step="0.01" min="0" max="4" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Penghasilan Orang Tua *</label>
                                <input type="number" name="penghasilan" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Jumlah Tanggungan *</label>
                                <input type="number" name="tanggungan" class="form-control" min="0" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Prestasi Akademik *</label>
                                <select name="prestasi" class="form-control" required>
                                    <option value="Rendah">Rendah</option>
                                    <option value="Sedang">Sedang</option>
                                    <option value="Tinggi">Tinggi</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Keaktifan Organisasi *</label>
                                <select name="organisasi" class="form-control" required>
                                    <option value="Kurang Aktif">Kurang Aktif</option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Sangat Aktif">Sangat Aktif</option>
                                </select>
                            </div>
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
    
    <!-- Modal Import -->
    <div class="modal fade" id="importModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="import.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="bi bi-upload"></i> Import Excel</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>File Excel (.xlsx)</label>
                            <input type="file" name="file" class="form-control" accept=".xlsx" required>
                            <small class="text-muted">Format: NIM, Nama, Prodi, Semester, IPK, Penghasilan, Tanggungan, Prestasi, Organisasi</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Import</button>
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
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                window.location.href = `hapus.php?id=${id}`;
            }
        }
    </script>
</body>
</html>