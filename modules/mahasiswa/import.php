<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file'])) {
    require_once '../../vendor/autoload.php'; // For PhpSpreadsheet
    
    $file = $_FILES['file']['tmp_name'];
    $extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    
    if ($extension != 'xlsx') {
        $_SESSION['error'] = 'File harus berformat .xlsx';
        header('Location: index.php');
        exit();
    }
    
    try {
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
        $spreadsheet = $reader->load($file);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();
        
        // Skip header row
        array_shift($rows);
        
        $success = 0;
        $failed = 0;
        
        foreach ($rows as $row) {
            if (empty($row[0])) continue; // Skip empty rows
            
            try {
                $stmt = $pdo->prepare("INSERT INTO mahasiswa (nim, nama, prodi, semester, ipk, penghasilan, tanggungan, prestasi, organisasi) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $row[0], // NIM
                    $row[1], // Nama
                    $row[2], // Prodi
                    $row[3], // Semester
                    $row[4], // IPK
                    $row[5], // Penghasilan
                    $row[6], // Tanggungan
                    $row[7], // Prestasi
                    $row[8]  // Organisasi
                ]);
                $success++;
            } catch (PDOException $e) {
                $failed++;
            }
        }
        
        $_SESSION['success'] = "Import berhasil: $success data, gagal: $failed data";
    } catch (Exception $e) {
        $_SESSION['error'] = 'Gagal import file: ' . $e->getMessage();
    }
} else {
    $_SESSION['error'] = 'Tidak ada file yang diupload';
}

header('Location: index.php');
exit();
?>