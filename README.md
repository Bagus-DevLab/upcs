# Sistem Deteksi Kualitas Buah Berbasis Aplikasi

> Tugas UTS Mata Kuliah Pemrograman Client Server

Aplikasi web untuk mendeteksi kualitas buah secara otomatis menggunakan pendekatan **Rule-Based Classification**. Sistem mengevaluasi beberapa variabel input (kematangan, tekstur, warna RGB, ukuran) dan menghasilkan keputusan apakah buah **layak** atau **tidak layak** konsumsi.

## Tech Stack

| Komponen | Teknologi |
|----------|-----------|
| Framework | Laravel 13 |
| Frontend | Blade + Tailwind CSS v4 |
| JavaScript | Alpine.js |
| Database | SQLite |
| Autentikasi | Laravel Breeze |
| Build Tool | Vite 8 |

## Variabel & Satuan

| No | Variabel | Satuan / Skala |
|----|----------|----------------|
| 1 | Data Jenis Buah | Kategori / Jumlah Jenis Buah |
| 2 | Tingkat Kematangan Buah | Skor 1-3 (1 = Mentah, 2 = Setengah Matang, 3 = Matang) |
| 3 | Gambar Digital Buah | File / Jumlah Gambar |
| 4 | Warna Buah | Nilai RGB (0-255) |
| 5 | Ukuran Buah | Panjang / Diameter (cm), Area (pixel) |
| 6 | Hasil Deteksi Kualitas | Kategori (0 = Tidak Layak, 1 = Layak) |
| 7 | Riwayat Pemeriksaan | Jumlah Sesi / Log |
| 8 | Model AI/ML | Akurasi Model (%) |
| 9 | Tekstur Buah | Kategori (Baik / Buruk) |

## Fitur Aplikasi

- **Dashboard** - Statistik ringkasan: total jenis buah, total pemeriksaan, distribusi kematangan, distribusi kualitas, performa model AI, dan 5 pemeriksaan terakhir.
- **Data Jenis Buah (CRUD)** - Tambah, edit, hapus, dan lihat daftar jenis buah beserta jumlah pemeriksaan masing-masing.
- **Form Deteksi Kualitas** - Input data buah (jenis, gambar, warna RGB dengan slider & preview, ukuran, tingkat kematangan, tekstur) lalu sistem menghitung skor kualitas secara otomatis.
- **Hasil Deteksi** - Menampilkan hasil LAYAK / TIDAK LAYAK dengan skor kualitas, akurasi model, detail warna & ukuran, serta progress bar performa.
- **Riwayat Pemeriksaan** - Tabel log seluruh pemeriksaan dengan filter (jenis buah, hasil, kematangan) dan pagination.
- **Model AI/ML** - Informasi model, statistik performa (rata-rata/tertinggi/terendah akurasi), distribusi akurasi, detail algoritma pembobotan, dan tabel variabel.
- **Autentikasi** - Login, register, forgot password, dan profil pengguna.

## Logika Deteksi (Rule-Based)

Sistem menggunakan pembobotan multi-variabel untuk menghitung skor kualitas:

| Variabel | Bobot | Keterangan |
|----------|-------|------------|
| Tingkat Kematangan | 30% | Matang = 30, Setengah Matang = 20, Mentah = 5 |
| Tekstur Buah | 25% | Baik = 25, Buruk = 5 |
| Warna (Kecerahan RGB) | 25% | Berdasarkan rata-rata nilai RGB |
| Ukuran (Proporsionalitas) | 20% | Berdasarkan rasio panjang/diameter |

**Threshold:** Skor >= 60 = **Layak**, Skor < 60 = **Tidak Layak**

## Instalasi & Menjalankan

### Prasyarat

- PHP >= 8.3
- Composer
- Node.js & NPM

### Langkah Instalasi

```bash
# 1. Clone repository
git clone <repository-url>
cd uts_pcs

# 2. Install dependensi PHP
composer install

# 3. Install dependensi Node.js
npm install

# 4. Salin file environment
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Buat file database SQLite
touch database/database.sqlite

# 7. Jalankan migrasi dan seeder
php artisan migrate --seed

# 8. Buat symbolic link untuk storage
php artisan storage:link

# 9. Build assets
npm run build
```

### Menjalankan Aplikasi

```bash
# Opsi 1: Server saja
php artisan serve

# Opsi 2: Server + Vite (hot reload untuk development)
composer dev
```

Buka browser dan akses `http://127.0.0.1:8000`

### Akun Default

| Email | Password |
|-------|----------|
| `admin@example.com` | `password` |

## Struktur Project

```
app/
├── Http/Controllers/
│   ├── DashboardController.php      # Statistik dashboard
│   ├── JenisBuahController.php      # CRUD jenis buah
│   ├── DeteksiController.php        # Form deteksi + logika rule-based
│   ├── RiwayatController.php        # Riwayat pemeriksaan + filter
│   └── ModelAiController.php        # Info model AI/ML
├── Models/
│   ├── User.php
│   ├── JenisBuah.php
│   └── Pemeriksaan.php
database/
├── migrations/
│   ├── *_create_jenis_buahs_table.php
│   └── *_create_pemeriksaans_table.php
├── seeders/
│   ├── DatabaseSeeder.php
│   ├── JenisBuahSeeder.php          # 10 jenis buah
│   └── PemeriksaanSeeder.php        # 25 data pemeriksaan dummy
resources/views/
├── layouts/
│   └── app.blade.php                # Layout utama dengan sidebar
├── dashboard.blade.php              # Halaman dashboard
├── jenis-buah/
│   ├── index.blade.php              # Tabel daftar jenis buah
│   ├── create.blade.php             # Form tambah
│   └── edit.blade.php               # Form edit
├── deteksi/
│   ├── create.blade.php             # Form deteksi kualitas
│   └── show.blade.php               # Hasil deteksi
├── riwayat/
│   └── index.blade.php              # Tabel riwayat + filter
└── model-ai/
    └── index.blade.php              # Info model AI/ML
```

## Data Seeder

Aplikasi sudah dilengkapi data dummy untuk keperluan demo:

- **10 Jenis Buah:** Apel, Mangga, Jeruk, Pisang, Anggur, Semangka, Strawberry, Pepaya, Nanas, Durian
- **25 Data Pemeriksaan:** Variasi hasil layak/tidak layak dengan berbagai kombinasi kematangan, tekstur, warna, dan ukuran

Untuk mereset database dan mengisi ulang data dummy:

```bash
php artisan migrate:fresh --seed
```
