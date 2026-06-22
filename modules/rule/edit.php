<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM rule_fuzzy WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    $_SESSION['error'] = 'Rule tidak ditemukan';
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rule_antecedent = $_POST['rule_antecedent'];
    $hasil = $_POST['hasil'];
    
    try {
        $stmt = $pdo->prepare("UPDATE rule_fuzzy SET rule_antecedent=?, hasil=? WHERE id=?");
        $stmt->execute([$rule_antecedent, $hasil, $id]);
        $_SESSION['success'] = 'Rule Fuzzy berhasil diupdate';
        header('Location: index.php');
        exit();
    } catch (PDOException $e) {
        $error = 'Gagal update rule: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Rule - Sistem Beasiswa</title>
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
                    <h5><i class="bi bi-pencil"></i> Edit Rule Fuzzy</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label>Rule Antecedent *</label>
                            <textarea name="rule_antecedent" class="form-control" rows="3" required><?= $data['rule_antecedent'] ?></textarea>
                            <small class="text-muted">Gunakan format: IF [kondisi] AND [kondisi] ...</small>
                        </div>
                        <div class="mb-3">
                            <label>Hasil *</label>
                            <select name="hasil" class="form-control" required>
                                <option value="Layak" <?= $data['hasil'] == 'Layak' ? 'selected' : '' ?>>Layak</option>
                                <option value="Tidak Layak" <?= $data['hasil'] == 'Tidak Layak' ? 'selected' : '' ?>>Tidak Layak</option>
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