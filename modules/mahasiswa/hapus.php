<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

$id = $_GET['id'] ?? 0;

try {
    $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = 'Data mahasiswa berhasil dihapus';
} catch (PDOException $e) {
    $_SESSION['error'] = 'Gagal menghapus data: ' . $e->getMessage();
}

header('Location: index.php');
exit();
?>