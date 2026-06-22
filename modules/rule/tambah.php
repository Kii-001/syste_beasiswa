<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rule_antecedent = $_POST['rule_antecedent'];
    $hasil = $_POST['hasil'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO rule_fuzzy (rule_antecedent, hasil) VALUES (?, ?)");
        $stmt->execute([$rule_antecedent, $hasil]);
        $_SESSION['success'] = 'Rule Fuzzy berhasil ditambahkan';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal menambahkan rule: ' . $e->getMessage();
    }
    
    header('Location: index.php');
    exit();
}
?>