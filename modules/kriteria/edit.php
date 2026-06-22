<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM kriteria WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    $_SESSION['error'] = 'Kriteria tidak ditemukan';
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode'];
    $nama_kriteria = $_POST['nama_kriteria'];
    $tipe = $_POST['tipe'];
    
    try {
        $stmt = $pdo->prepare("UPDATE kriteria SET kode=?, nama_kriteria=?, tipe=? WHERE id=?");
        $stmt->execute([$kode, $nama_kriteria, $tipe, $id]);
        $_SESSION['success'] = 'Kriteria berhasil diupdate';
        header('Location: index.php');
        exit();
    } catch (PDOException $e) {
        $error = 'Gagal update kriteria: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kriteria - Sistem Beasiswa</title>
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
                    <h5><i class="bi bi-pencil"></i> Edit Kriteria</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label>Kode Kriteria *</label>
                            <input type="text" name="kode" class="form-control" value="<?= $data['kode'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Nama Kriteria *</label>
                            <input type="text" name="nama_kriteria" class="form-control" value="<?= $data['nama_kriteria'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Tipe *</label>
                            <select name="tipe" class="form-control" required>
                                <option value="Benefit" <?= $data['tipe'] == 'Benefit' ? 'selected' : '' ?>>Benefit</option>
                                <option value="Cost" <?= $data['tipe'] == 'Cost' ? 'selected' : '' ?>>Cost</option>
                            </select>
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