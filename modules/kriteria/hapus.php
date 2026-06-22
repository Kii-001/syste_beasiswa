<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

$id = $_GET['id'] ?? 0;

try {
    $stmt = $pdo->prepare("DELETE FROM kriteria WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = 'Kriteria berhasil dihapus';
} catch (PDOException $e) {
    $_SESSION['error'] = 'Gagal menghapus kriteria: ' . $e->getMessage();
}

header('Location: index.php');
exit();
?>