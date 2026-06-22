<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

$nim = $_GET['id'] ?? '';

// Get student data
$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE nim = ?");
$stmt->execute([$nim]);
$mhs = $stmt->fetch();

if (!$mhs) {
    $_SESSION['error'] = 'Mahasiswa tidak ditemukan';
    header('Location: ../hasil/');
    exit();
}

// Get result
$stmt = $pdo->prepare("SELECT * FROM hasil_perhitungan WHERE mahasiswa_id = ?");
$stmt->execute([$mhs['id']]);
$result = $stmt->fetch();

if (!$result) {
    $_SESSION['error'] = 'Perhitungan belum dilakukan untuk mahasiswa ini';
    header('Location: ../hasil/');
    exit();
}

// Get all rules
$stmt = $pdo->query("SELECT * FROM rule_fuzzy");
$rules = $stmt->fetchAll();

// Fuzzy membership functions (same as in proses.php)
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

// Calculate details
$ipk = $mhs['ipk'];
$penghasilan = $mhs['penghasilan'];
$tanggungan = $mhs['tanggungan'];
$prestasi = $mhs['prestasi'];
$organisasi = $mhs['organisasi'];

$z_values = [];
$alpha_values = [];
$rule_details = [];

foreach ($rules as $rule) {
    $antecedent = $rule['rule_antecedent'];
    $hasil = $rule['hasil'];
    
    $conditions = explode(' AND ', str_replace('IF ', '', $antecedent));
    $alpha = 1;
    $memberships = [];
    
    foreach ($conditions as $cond) {
        $cond = trim($cond);
        $val = 0;
        if (strpos($cond, 'IPK') !== false) {
            if (strpos($cond, 'Tinggi') !== false) $val = membership_ipk($ipk, 'Tinggi');
            elseif (strpos($cond, 'Sedang') !== false) $val = membership_ipk($ipk, 'Sedang');
            elseif (strpos($cond, 'Rendah') !== false) $val = membership_ipk($ipk, 'Rendah');
        } elseif (strpos($cond, 'Penghasilan') !== false) {
            if (strpos($cond, 'Tinggi') !== false) $val = membership_penghasilan($penghasilan, 'Tinggi');
            elseif (strpos($cond, 'Sedang') !== false) $val = membership_penghasilan($penghasilan, 'Sedang');
            elseif (strpos($cond, 'Rendah') !== false) $val = membership_penghasilan($penghasilan, 'Rendah');
        } elseif (strpos($cond, 'Tanggungan') !== false) {
            if (strpos($cond, 'Banyak') !== false) $val = membership_tanggungan($tanggungan, 'Banyak');
            elseif (strpos($cond, 'Sedang') !== false) $val = membership_tanggungan($tanggungan, 'Sedang');
            elseif (strpos($cond, 'Sedikit') !== false) $val = membership_tanggungan($tanggungan, 'Sedikit');
        } elseif (strpos($cond, 'Prestasi') !== false) {
            if (strpos($cond, 'Tinggi') !== false) $val = membership_prestasi($prestasi, 'Tinggi');
            elseif (strpos($cond, 'Sedang') !== false) $val = membership_prestasi($prestasi, 'Sedang');
            elseif (strpos($cond, 'Rendah') !== false) $val = membership_prestasi($prestasi, 'Rendah');
        } elseif (strpos($cond, 'Organisasi') !== false) {
            if (strpos($cond, 'Sangat Aktif') !== false) $val = membership_organisasi($organisasi, 'Sangat Aktif');
            elseif (strpos($cond, 'Aktif') !== false) $val = membership_organisasi($organisasi, 'Aktif');
            elseif (strpos($cond, 'Kurang Aktif') !== false) $val = membership_organisasi($organisasi, 'Kurang Aktif');
        }
        $memberships[] = $val;
        $alpha = min($alpha, $val);
    }
    
    if ($alpha > 0) {
        $z = $hasil == 'Layak' ? 0.8 : 0.2;
        $alpha_values[] = $alpha;
        $z_values[] = $alpha * $z;
        $rule_details[] = [
            'rule' => $rule['rule_antecedent'],
            'hasil' => $hasil,
            'memberships' => $memberships,
            'alpha' => $alpha,
            'z' => $z
        ];
    }
}

$total_alpha = array_sum($alpha_values);
$nilai_fuzzy = count($z_values) > 0 ? array_sum($z_values) / $total_alpha : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Perhitungan - Sistem Beasiswa</title>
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
                    <h5><i class="bi bi-calculator"></i> Detail Perhitungan - <?= $mhs['nama'] ?></h5>
                </div>
                <div class="card-body">
                    <!-- Student Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr><th>NIM</th><td><?= $mhs['nim'] ?></td></tr>
                                <tr><th>Nama</th><td><?= $mhs['nama'] ?></td></tr>
                                <tr><th>Program Studi</th><td><?= $mhs['prodi'] ?></td></tr>
                                <tr><th>Semester</th><td><?= $mhs['semester'] ?></td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr><th>IPK</th><td><?= number_format($mhs['ipk'], 2) ?></td></tr>
                                <tr><th>Penghasilan</th><td>Rp <?= number_format($mhs['penghasilan'], 0, ',', '.') ?></td></tr>
                                <tr><th>Tanggungan</th><td><?= $mhs['tanggungan'] ?></td></tr>
                                <tr><th>Prestasi</th><td><?= $mhs['prestasi'] ?></td></tr>
                                <tr><th>Organisasi</th><td><?= $mhs['organisasi'] ?></td></tr>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Fuzzifikasi -->
                    <h6 class="mt-4">A. Fuzzifikasi</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Kriteria</th>
                                    <th>Nilai Input</th>
                                    <th>Rendah/Kurang</th>
                                    <th>Sedang/Aktif</th>
                                    <th>Tinggi/Sangat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>IPK</td>
                                    <td><?= number_format($ipk, 2) ?></td>
                                    <td><?= number_format(membership_ipk($ipk, 'Rendah'), 4) ?></td>
                                    <td><?= number_format(membership_ipk($ipk, 'Sedang'), 4) ?></td>
                                    <td><?= number_format(membership_ipk($ipk, 'Tinggi'), 4) ?></td>
                                </tr>
                                <tr>
                                    <td>Penghasilan</td>
                                    <td>Rp <?= number_format($penghasilan, 0, ',', '.') ?></td>
                                    <td><?= number_format(membership_penghasilan($penghasilan, 'Rendah'), 4) ?></td>
                                    <td><?= number_format(membership_penghasilan($penghasilan, 'Sedang'), 4) ?></td>
                                    <td><?= number_format(membership_penghasilan($penghasilan, 'Tinggi'), 4) ?></td>
                                </tr>
                                <tr>
                                    <td>Tanggungan</td>
                                    <td><?= $tanggungan ?></td>
                                    <td><?= number_format(membership_tanggungan($tanggungan, 'Sedikit'), 4) ?></td>
                                    <td><?= number_format(membership_tanggungan($tanggungan, 'Sedang'), 4) ?></td>
                                    <td><?= number_format(membership_tanggungan($tanggungan, 'Banyak'), 4) ?></td>
                                </tr>
                                <tr>
                                    <td>Prestasi</td>
                                    <td><?= $prestasi ?></td>
                                    <td><?= number_format(membership_prestasi($prestasi, 'Rendah'), 4) ?></td>
                                    <td><?= number_format(membership_prestasi($prestasi, 'Sedang'), 4) ?></td>
                                    <td><?= number_format(membership_prestasi($prestasi, 'Tinggi'), 4) ?></td>
                                </tr>
                                <tr>
                                    <td>Organisasi</td>
                                    <td><?= $organisasi ?></td>
                                    <td><?= number_format(membership_organisasi($organisasi, 'Kurang Aktif'), 4) ?></td>
                                    <td><?= number_format(membership_organisasi($organisasi, 'Aktif'), 4) ?></td>
                                    <td><?= number_format(membership_organisasi($organisasi, 'Sangat Aktif'), 4) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Inferensi -->
                    <h6 class="mt-4">B. Inferensi & Defuzzifikasi</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Rule</th>
                                    <th>α-predikat</th>
                                    <th>Z</th>
                                    <th>α × Z</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rule_details as $index => $rd): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= $rd['rule'] ?> → <?= $rd['hasil'] ?></td>
                                    <td><?= number_format($rd['alpha'], 4) ?></td>
                                    <td><?= number_format($rd['z'], 4) ?></td>
                                    <td><?= number_format($rd['alpha'] * $rd['z'], 4) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($rule_details)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada rule yang aktif</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total α = <?= number_format($total_alpha, 4) ?></th>
                                    <th colspan="2">Nilai Akhir = <?= number_format($nilai_fuzzy, 4) ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <!-- Result -->
                    <div class="alert <?= $result['status'] == 'Layak Menerima Beasiswa' ? 'alert-success' : 'alert-danger' ?> mt-4">
                        <h5>Hasil Akhir</h5>
                        <p><strong>Nilai Fuzzy:</strong> <?= number_format($nilai_fuzzy, 4) ?></p>
                        <p><strong>Status:</strong> <?= $result['status'] ?></p>
                        <p><strong>Ranking:</strong> <?= $result['ranking'] ?></p>
                    </div>
                    
                    <div class="mt-3">
                        <a href="../hasil/" class="btn btn-secondary">Kembali ke Hasil</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>