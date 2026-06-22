<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

// Clear previous results
$pdo->query("TRUNCATE TABLE hasil_perhitungan");

// Get all students
$stmt = $pdo->query("SELECT * FROM mahasiswa");
$mahasiswa = $stmt->fetchAll();

// Get all rules
$stmt = $pdo->query("SELECT * FROM rule_fuzzy");
$rules = $stmt->fetchAll();

// Fuzzy membership functions
function membership_ipk($ipk, $level) {
    if ($level == 'Rendah') {
        if ($ipk <= 2.0) return 1;
        if ($ipk >= 3.0) return 0;
        return (3.0 - $ipk) / (3.0 - 2.0);
    } elseif ($level == 'Sedang') {
        if ($ipk <= 2.5 || $ipk >= 3.5) return 0;
        if ($ipk >= 2.5 && $ipk <= 3.0) return ($ipk - 2.5) / (3.0 - 2.5);
        if ($ipk >= 3.0 && $ipk <= 3.5) return (3.5 - $ipk) / (3.5 - 3.0);
        return 0;
    } elseif ($level == 'Tinggi') {
        if ($ipk <= 3.0) return 0;
        if ($ipk >= 4.0) return 1;
        return ($ipk - 3.0) / (4.0 - 3.0);
    }
    return 0;
}

function membership_penghasilan($penghasilan, $level) {
    if ($level == 'Rendah') {
        if ($penghasilan <= 0) return 1;
        if ($penghasilan >= 2000000) return 0;
        return (2000000 - $penghasilan) / 2000000;
    } elseif ($level == 'Sedang') {
        if ($penghasilan <= 1000000 || $penghasilan >= 5000000) return 0;
        if ($penghasilan >= 1000000 && $penghasilan <= 3000000) return ($penghasilan - 1000000) / 2000000;
        if ($penghasilan >= 3000000 && $penghasilan <= 5000000) return (5000000 - $penghasilan) / 2000000;
        return 0;
    } elseif ($level == 'Tinggi') {
        if ($penghasilan <= 4000000) return 0;
        if ($penghasilan >= 10000000) return 1;
        return ($penghasilan - 4000000) / (10000000 - 4000000);
    }
    return 0;
}

function membership_tanggungan($tanggungan, $level) {
    if ($level == 'Sedikit') {
        if ($tanggungan <= 1) return 1;
        if ($tanggungan >= 2) return 0;
        return (2 - $tanggungan) / (2 - 1);
    } elseif ($level == 'Sedang') {
        if ($tanggungan <= 2 || $tanggungan >= 4) return 0;
        if ($tanggungan >= 2 && $tanggungan <= 3) return ($tanggungan - 2) / (3 - 2);
        if ($tanggungan >= 3 && $tanggungan <= 4) return (4 - $tanggungan) / (4 - 3);
        return 0;
    } elseif ($level == 'Banyak') {
        if ($tanggungan <= 4) return 0;
        if ($tanggungan >= 8) return 1;
        return ($tanggungan - 4) / (8 - 4);
    }
    return 0;
}

function membership_prestasi($prestasi, $level) {
    $levels = ['Rendah' => 0.2, 'Sedang' => 0.5, 'Tinggi' => 0.8];
    $val = $levels[$prestasi] ?? 0;
    if ($level == 'Rendah') return $val <= 0.3 ? 1 : max(0, (0.5 - $val) / 0.2);
    if ($level == 'Sedang') return $val >= 0.4 && $val <= 0.6 ? 1 : 0;
    if ($level == 'Tinggi') return $val >= 0.7 ? 1 : max(0, ($val - 0.5) / 0.2);
    return 0;
}

function membership_organisasi($organisasi, $level) {
    $levels = ['Kurang Aktif' => 0.2, 'Aktif' => 0.5, 'Sangat Aktif' => 0.8];
    $val = $levels[$organisasi] ?? 0;
    if ($level == 'Kurang Aktif') return $val <= 0.3 ? 1 : max(0, (0.5 - $val) / 0.2);
    if ($level == 'Aktif') return $val >= 0.4 && $val <= 0.6 ? 1 : 0;
    if ($level == 'Sangat Aktif') return $val >= 0.7 ? 1 : max(0, ($val - 0.5) / 0.2);
    return 0;
}

// Process each student
foreach ($mahasiswa as $mhs) {
    $ipk = $mhs['ipk'];
    $penghasilan = $mhs['penghasilan'];
    $tanggungan = $mhs['tanggungan'];
    $prestasi = $mhs['prestasi'];
    $organisasi = $mhs['organisasi'];
    
    $z_values = [];
    $alpha_values = [];
    
    foreach ($rules as $rule) {
        $antecedent = $rule['rule_antecedent'];
        $hasil = $rule['hasil'];
        
        // Parse rule and evaluate
        $conditions = explode(' AND ', str_replace('IF ', '', $antecedent));
        $alpha = 1;
        
        foreach ($conditions as $cond) {
            $cond = trim($cond);
            if (strpos($cond, 'IPK') !== false) {
                if (strpos($cond, 'Tinggi') !== false) $alpha = min($alpha, membership_ipk($ipk, 'Tinggi'));
                elseif (strpos($cond, 'Sedang') !== false) $alpha = min($alpha, membership_ipk($ipk, 'Sedang'));
                elseif (strpos($cond, 'Rendah') !== false) $alpha = min($alpha, membership_ipk($ipk, 'Rendah'));
            } elseif (strpos($cond, 'Penghasilan') !== false) {
                if (strpos($cond, 'Tinggi') !== false) $alpha = min($alpha, membership_penghasilan($penghasilan, 'Tinggi'));
                elseif (strpos($cond, 'Sedang') !== false) $alpha = min($alpha, membership_penghasilan($penghasilan, 'Sedang'));
                elseif (strpos($cond, 'Rendah') !== false) $alpha = min($alpha, membership_penghasilan($penghasilan, 'Rendah'));
            } elseif (strpos($cond, 'Tanggungan') !== false) {
                if (strpos($cond, 'Banyak') !== false) $alpha = min($alpha, membership_tanggungan($tanggungan, 'Banyak'));
                elseif (strpos($cond, 'Sedang') !== false) $alpha = min($alpha, membership_tanggungan($tanggungan, 'Sedang'));
                elseif (strpos($cond, 'Sedikit') !== false) $alpha = min($alpha, membership_tanggungan($tanggungan, 'Sedikit'));
            } elseif (strpos($cond, 'Prestasi') !== false) {
                if (strpos($cond, 'Tinggi') !== false) $alpha = min($alpha, membership_prestasi($prestasi, 'Tinggi'));
                elseif (strpos($cond, 'Sedang') !== false) $alpha = min($alpha, membership_prestasi($prestasi, 'Sedang'));
                elseif (strpos($cond, 'Rendah') !== false) $alpha = min($alpha, membership_prestasi($prestasi, 'Rendah'));
            } elseif (strpos($cond, 'Organisasi') !== false) {
                if (strpos($cond, 'Sangat Aktif') !== false) $alpha = min($alpha, membership_organisasi($organisasi, 'Sangat Aktif'));
                elseif (strpos($cond, 'Aktif') !== false) $alpha = min($alpha, membership_organisasi($organisasi, 'Aktif'));
                elseif (strpos($cond, 'Kurang Aktif') !== false) $alpha = min($alpha, membership_organisasi($organisasi, 'Kurang Aktif'));
            }
        }
        
        if ($alpha > 0) {
            $z = $hasil == 'Layak' ? 0.8 : 0.2;
            $alpha_values[] = $alpha;
            $z_values[] = $alpha * $z;
        }
    }
    
    // Defuzzification
    if (count($alpha_values) > 0) {
        $total_alpha = array_sum($alpha_values);
        $nilai_fuzzy = array_sum($z_values) / $total_alpha;
        $status = $nilai_fuzzy >= 0.5 ? 'Layak Menerima Beasiswa' : 'Tidak Layak';
    } else {
        $nilai_fuzzy = 0;
        $status = 'Tidak Layak';
    }
    
    // Save result
    $stmt = $pdo->prepare("INSERT INTO hasil_perhitungan (mahasiswa_id, nilai_fuzzy, status) VALUES (?, ?, ?)");
    $stmt->execute([$mhs['id'], $nilai_fuzzy, $status]);
}

// Update ranking
$stmt = $pdo->query("
    SELECT id, nilai_fuzzy 
    FROM hasil_perhitungan 
    ORDER BY nilai_fuzzy DESC
");
$rank = 1;
while ($row = $stmt->fetch()) {
    $update = $pdo->prepare("UPDATE hasil_perhitungan SET ranking = ? WHERE id = ?");
    $update->execute([$rank, $row['id']]);
    $rank++;
}

$_SESSION['success'] = 'Proses perhitungan berhasil dilakukan';
header('Location: ../hasil/');
exit();
?>