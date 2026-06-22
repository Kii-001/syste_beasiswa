# Sistem Pendukung Keputusan Penentuan Penerima Beasiswa
## Menggunakan Metode Fuzzy Tsukamoto

### Deskripsi
Sistem ini digunakan untuk membantu pihak kampus menentukan mahasiswa yang layak menerima beasiswa berdasarkan beberapa kriteria menggunakan metode Fuzzy Tsukamoto.

### Fitur
- ✅ Login dengan password_hash()
- ✅ Dashboard dengan statistik dan chart
- ✅ CRUD Mahasiswa dengan pagination dan search
- ✅ CRUD Kriteria
- ✅ CRUD Rule Fuzzy (minimal 20 rule)
- ✅ Perhitungan Fuzzy Tsukamoto
- ✅ Hasil seleksi dengan ranking
- ✅ Detail perhitungan transparan
- ✅ Laporan PDF
- ✅ Import/Export Excel
- ✅ Responsive Design

### Kriteria
1. **IPK** (Benefit) - 2.00 - 4.00
2. **Penghasilan Orang Tua** (Cost) - 0 - 10.000.000
3. **Jumlah Tanggungan** (Benefit) - 1 - 8
4. **Prestasi Akademik** (Benefit) - Rendah, Sedang, Tinggi
5. **Keaktifan Organisasi** (Benefit) - Kurang Aktif, Aktif, Sangat Aktif

### Teknologi
- PHP 8 Native
- MySQL
- HTML5, CSS3, Bootstrap 5
- JavaScript, Chart.js
- Responsive Design

### Instalasi

1. **Clone repository**
```bash
git clone https://github.com/yourusername/beasiswa-system.git