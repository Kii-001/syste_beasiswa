<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    $_SESSION['error'] = 'Data mahasiswa tidak ditemukan';
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $semester = $_POST['semester'];
    $ipk = $_POST['ipk'];
    $penghasilan = $_POST['penghasilan'];
    $tanggungan = $_POST['tanggungan'];
    $prestasi = $_POST['prestasi'];
    $organisasi = $_POST['organisasi'];
    
    try {
        $stmt = $pdo->prepare("UPDATE mahasiswa SET nim=?, nama=?, prodi=?, semester=?, ipk=?, penghasilan=?, tanggungan=?, prestasi=?, organisasi=? WHERE id=?");
        $stmt->execute([$nim, $nama, $prodi, $semester, $ipk, $penghasilan, $tanggungan, $prestasi, $organisasi, $id]);
        $_SESSION['success'] = 'Data mahasiswa berhasil diupdate';
        header('Location: index.php');
        exit();
    } catch (PDOException $e) {
        $error = 'Gagal update data: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - Sistem Beasiswa</title>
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
                    <h5><i class="bi bi-pencil"></i> Edit Data Mahasiswa</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>NIM *</label>
                                <input type="text" name="nim" class="form-control" value="<?= $data['nim'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Nama Mahasiswa *</label>
                                <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Program Studi *</label>
                                <select name="prodi" class="form-control" required>
                                    <option value="Teknik Informatika" <?= $data['prodi'] == 'Teknik Informatika' ? 'selected' : '' ?>>Teknik Informatika</option>
                                    <option value="Sistem Informasi" <?= $data['prodi'] == 'Sistem Informasi' ? 'selected' : '' ?>>Sistem Informasi</option>
                                    <option value="Manajemen Informatika" <?= $data['prodi'] == 'Manajemen Informatika' ? 'selected' : '' ?>>Manajemen Informatika</option>
                                    <option value="Teknik Komputer" <?= $data['prodi'] == 'Teknik Komputer' ? 'selected' : '' ?>>Teknik Komputer</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Semester *</label>
                                <input type="number" name="semester" class="form-control" min="1" max="14" value="<?= $data['semester'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>IPK *</label>
                                <input type="number" name="ipk" class="form-control" step="0.01" min="0" max="4" value="<?= $data['ipk'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Penghasilan Orang Tua *</label>
                                <input type="number" name="penghasilan" class="form-control" value="<?= $data['penghasilan'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Jumlah Tanggungan *</label>
                                <input type="number" name="tanggungan" class="form-control" min="0" value="<?= $data['tanggungan'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Prestasi Akademik *</label>
                                <select name="prestasi" class="form-control" required>
                                    <option value="Rendah" <?= $data['prestasi'] == 'Rendah' ? 'selected' : '' ?>>Rendah</option>
                                    <option value="Sedang" <?= $data['prestasi'] == 'Sedang' ? 'selected' : '' ?>>Sedang</option>
                                    <option value="Tinggi" <?= $data['prestasi'] == 'Tinggi' ? 'selected' : '' ?>>Tinggi</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Keaktifan Organisasi *</label>
                                <select name="organisasi" class="form-control" required>
                                    <option value="Kurang Aktif" <?= $data['organisasi'] == 'Kurang Aktif' ? 'selected' : '' ?>>Kurang Aktif</option>
                                    <option value="Aktif" <?= $data['organisasi'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="Sangat Aktif" <?= $data['organisasi'] == 'Sangat Aktif' ? 'selected' : '' ?>>Sangat Aktif</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="index.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>