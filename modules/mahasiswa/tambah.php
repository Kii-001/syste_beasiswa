<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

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
        $stmt = $pdo->prepare("INSERT INTO mahasiswa (nim, nama, prodi, semester, ipk, penghasilan, tanggungan, prestasi, organisasi) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nim, $nama, $prodi, $semester, $ipk, $penghasilan, $tanggungan, $prestasi, $organisasi]);
        
        $_SESSION['success'] = 'Data mahasiswa berhasil ditambahkan';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal menambahkan data: ' . $e->getMessage();
    }
    
    header('Location: index.php');
    exit();
}
?>