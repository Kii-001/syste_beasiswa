<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode'];
    $nama_kriteria = $_POST['nama_kriteria'];
    $tipe = $_POST['tipe'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO kriteria (kode, nama_kriteria, tipe) VALUES (?, ?, ?)");
        $stmt->execute([$kode, $nama_kriteria, $tipe]);
        $_SESSION['success'] = 'Kriteria berhasil ditambahkan';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal menambahkan kriteria: ' . $e->getMessage();
    }
    
    header('Location: index.php');
    exit();
}
?>