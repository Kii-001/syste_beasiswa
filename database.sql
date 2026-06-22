CREATE DATABASE IF NOT EXISTS beasiswa_system;
USE beasiswa_system;

-- Table: users
CREATE TABLE users (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: mahasiswa
CREATE TABLE mahasiswa (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nim VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    prodi VARCHAR(50) NOT NULL,
    semester INT(2) NOT NULL,
    ipk DECIMAL(3,2) NOT NULL,
    penghasilan DECIMAL(15,2) NOT NULL,
    tanggungan INT(2) NOT NULL,
    prestasi ENUM('Rendah', 'Sedang', 'Tinggi') NOT NULL,
    organisasi ENUM('Kurang Aktif', 'Aktif', 'Sangat Aktif') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: kriteria
CREATE TABLE kriteria (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    kode VARCHAR(10) UNIQUE NOT NULL,
    nama_kriteria VARCHAR(50) NOT NULL,
    tipe ENUM('Benefit', 'Cost') NOT NULL
);

-- Table: rule_fuzzy
CREATE TABLE rule_fuzzy (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    rule_antecedent TEXT NOT NULL,
    hasil ENUM('Layak', 'Tidak Layak') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: hasil_perhitungan
CREATE TABLE hasil_perhitungan (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    mahasiswa_id INT(11) NOT NULL,
    nilai_fuzzy DECIMAL(10,4) NOT NULL,
    ranking INT(11),
    status ENUM('Layak Menerima Beasiswa', 'Tidak Layak') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa(id) ON DELETE CASCADE
);

-- Insert default user (admin/admin123)
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert default kriteria
INSERT INTO kriteria (kode, nama_kriteria, tipe) VALUES
('C1', 'IPK', 'Benefit'),
('C2', 'Penghasilan Orang Tua', 'Cost'),
('C3', 'Jumlah Tanggungan', 'Benefit'),
('C4', 'Prestasi Akademik', 'Benefit'),
('C5', 'Keaktifan Organisasi', 'Benefit');

-- Insert sample rules
INSERT INTO rule_fuzzy (rule_antecedent, hasil) VALUES
('IF IPK Tinggi AND Penghasilan Rendah AND Tanggungan Banyak', 'Layak'),
('IF IPK Tinggi AND Penghasilan Rendah AND Tanggungan Sedang', 'Layak'),
('IF IPK Tinggi AND Penghasilan Sedang AND Tanggungan Banyak', 'Layak'),
('IF IPK Sedang AND Penghasilan Rendah AND Tanggungan Banyak', 'Layak'),
('IF IPK Sedang AND Penghasilan Rendah AND Tanggungan Sedang', 'Layak'),
('IF IPK Tinggi AND Penghasilan Rendah AND Prestasi Tinggi', 'Layak'),
('IF IPK Tinggi AND Penghasilan Rendah AND Organisasi Sangat Aktif', 'Layak'),
('IF IPK Sedang AND Penghasilan Rendah AND Prestasi Tinggi', 'Layak'),
('IF IPK Rendah AND Penghasilan Tinggi', 'Tidak Layak'),
('IF IPK Rendah AND Penghasilan Sedang', 'Tidak Layak'),
('IF IPK Sedang AND Penghasilan Tinggi', 'Tidak Layak'),
('IF IPK Tinggi AND Penghasilan Tinggi', 'Tidak Layak'),
('IF IPK Rendah AND Tanggungan Sedikit', 'Tidak Layak'),
('IF IPK Rendah AND Prestasi Rendah', 'Tidak Layak'),
('IF IPK Rendah AND Organisasi Kurang Aktif', 'Tidak Layak'),
('IF IPK Sedang AND Penghasilan Tinggi AND Tanggungan Sedikit', 'Tidak Layak'),
('IF IPK Rendah AND Penghasilan Sedang AND Tanggungan Sedikit', 'Tidak Layak'),
('IF IPK Sedang AND Penghasilan Tinggi AND Prestasi Rendah', 'Tidak Layak'),
('IF IPK Tinggi AND Penghasilan Tinggi AND Tanggungan Sedikit', 'Tidak Layak'),
('IF IPK Rendah AND Penghasilan Rendah AND Tanggungan Sedikit', 'Tidak Layak'),
('IF IPK Sedang AND Penghasilan Sedang AND Prestasi Sedang', 'Tidak Layak');