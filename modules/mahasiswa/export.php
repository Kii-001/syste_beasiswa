<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';
require_once '../../vendor/autoload.php';

$stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY id");
$data = $stmt->fetchAll();

$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header
$headers = ['NIM', 'Nama', 'Program Studi', 'Semester', 'IPK', 'Penghasilan', 'Tanggungan', 'Prestasi', 'Organisasi'];
foreach ($headers as $index => $header) {
    $sheet->setCellValue(chr(65 + $index) . '1', $header);
    $sheet->getStyle(chr(65 + $index) . '1')->getFont()->setBold(true);
}

// Data
$row = 2;
foreach ($data as $item) {
    $sheet->setCellValue('A' . $row, $item['nim']);
    $sheet->setCellValue('B' . $row, $item['nama']);
    $sheet->setCellValue('C' . $row, $item['prodi']);
    $sheet->setCellValue('D' . $row, $item['semester']);
    $sheet->setCellValue('E' . $row, $item['ipk']);
    $sheet->setCellValue('F' . $row, $item['penghasilan']);
    $sheet->setCellValue('G' . $row, $item['tanggungan']);
    $sheet->setCellValue('H' . $row, $item['prestasi']);
    $sheet->setCellValue('I' . $row, $item['organisasi']);
    $row++;
}

// Auto size columns
foreach (range('A', 'I') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Data_Mahasiswa_' . date('Y-m-d') . '.xlsx"');
header('Cache-Control: max-age=0');

$writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
$writer->save('php://output');
exit();
?>