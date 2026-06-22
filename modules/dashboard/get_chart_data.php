<?php
require_once '../../config/database.php';

$stmt = $pdo->query("SELECT COUNT(*) as total FROM hasil_perhitungan WHERE status = 'Layak Menerima Beasiswa'");
$layak = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM hasil_perhitungan WHERE status = 'Tidak Layak'");
$tidak_layak = $stmt->fetch()['total'];

echo json_encode([
    'layak' => (int)$layak,
    'tidak_layak' => (int)$tidak_layak
]);
?>