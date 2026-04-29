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
| Autentikasi Web | Laravel Breeze |
| Autentikasi API | Laravel Sanctum (Token-based) |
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

### Web Interface (Blade)
- **Dashboard** - Statistik ringkasan: total jenis buah, total pemeriksaan, distribusi kematangan, distribusi kualitas, performa model AI, dan 5 pemeriksaan terakhir.
- **Data Jenis Buah (CRUD)** - Tambah, edit, hapus, dan lihat daftar jenis buah beserta jumlah pemeriksaan masing-masing.
- **Form Deteksi Kualitas** - Input data buah (jenis, gambar, warna RGB dengan slider & preview, ukuran, tingkat kematangan, tekstur) lalu sistem menghitung skor kualitas secara otomatis.
- **Hasil Deteksi** - Menampilkan hasil LAYAK / TIDAK LAYAK dengan skor kualitas, akurasi model, detail warna & ukuran, serta progress bar performa.
- **Riwayat Pemeriksaan** - Tabel log seluruh pemeriksaan dengan filter (jenis buah, hasil, kematangan) dan pagination.
- **Model AI/ML** - Informasi model, statistik performa (rata-rata/tertinggi/terendah akurasi), distribusi akurasi, detail algoritma pembobotan, dan tabel variabel.
- **Autentikasi** - Login, register, forgot password, dan profil pengguna.

### REST API (JSON)
Semua fitur di atas juga tersedia dalam bentuk REST API dengan response JSON untuk testing via Postman/Thunder Client.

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

---

## 📡 API Documentation

### Base URL
```
http://127.0.0.1:8000/api
```

### Authentication
API menggunakan **Laravel Sanctum** dengan autentikasi berbasis token Bearer.

### Response Format
Semua endpoint API mengembalikan response dalam format JSON:

```json
{
    "success": true,
    "message": "Pesan sukses/error",
    "data": { ... }
}
```

### API Endpoints

#### 🔐 Authentication

| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| POST | `/api/login` | ❌ | Login dan dapatkan token |
| POST | `/api/logout` | ✅ | Logout dan revoke token |
| GET | `/api/user` | ✅ | Info user yang sedang login |

**Login Request:**
```json
POST /api/login
Content-Type: application/json

{
    "email": "admin@example.com",
    "password": "password"
}
```

**Login Response:**
```json
{
    "success": true,
    "message": "Login berhasil",
    "data": {
        "user": {
            "id": 1,
            "name": "Bagus",
            "email": "admin@example.com"
        },
        "token": "1|abcdef123456..."
    }
}
```

**Cara Menggunakan Token:**
Setelah login, gunakan token di header semua request berikutnya:
```
Authorization: Bearer {token}
```

---

#### 📊 Dashboard

| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| GET | `/api/dashboard` | ✅ | Statistik dashboard lengkap |

**Response:**
```json
{
    "success": true,
    "message": "Data dashboard berhasil diambil",
    "data": {
        "statistik": {
            "total_jenis_buah": 10,
            "total_pemeriksaan": 25,
            "total_layak": 16,
            "total_tidak_layak": 9,
            "persen_layak": 64.0,
            "persen_tidak_layak": 36.0,
            "rata_akurasi": 88.9
        },
        "distribusi_kematangan": { ... },
        "pemeriksaan_terakhir": [ ... ],
        "statistik_per_buah": [ ... ]
    }
}
```

---

#### 🍎 Jenis Buah (CRUD)

| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| GET | `/api/jenis-buah` | ✅ | List semua jenis buah |
| POST | `/api/jenis-buah` | ✅ | Tambah jenis buah baru |
| GET | `/api/jenis-buah/{id}` | ✅ | Detail jenis buah + 5 pemeriksaan terakhir |
| PUT | `/api/jenis-buah/{id}` | ✅ | Update jenis buah |
| DELETE | `/api/jenis-buah/{id}` | ✅ | Hapus jenis buah |

**Create Request:**
```json
POST /api/jenis-buah
Authorization: Bearer {token}
Content-Type: application/json

{
    "nama": "Melon",
    "deskripsi": "Buah melon segar dengan daging buah oranye yang manis."
}
```

---

#### 🔍 Deteksi Kualitas

| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| POST | `/api/deteksi` | ✅ | Submit deteksi kualitas buah |
| GET | `/api/deteksi/{id}` | ✅ | Lihat hasil deteksi |

**Submit Deteksi (JSON):**
```json
POST /api/deteksi
Authorization: Bearer {token}
Content-Type: application/json

{
    "jenis_buah_id": 1,
    "warna_r": 200,
    "warna_g": 50,
    "warna_b": 50,
    "panjang": 7.5,
    "diameter": 8.0,
    "area": 5024,
    "tingkat_kematangan": 3,
    "tekstur": "baik",
    "catatan": "Apel merah segar dari kebun"
}
```

**Submit Deteksi (Form-Data dengan Upload Gambar):**
```
POST /api/deteksi
Authorization: Bearer {token}
Content-Type: multipart/form-data

jenis_buah_id: 2
gambar: [file]
warna_r: 255
warna_g: 200
warna_b: 0
panjang: 12.0
diameter: 8.5
area: 8010
tingkat_kematangan: 3
tekstur: baik
catatan: Mangga harum manis matang sempurna
```

**Response:**
```json
{
    "success": true,
    "message": "Deteksi kualitas buah berhasil dilakukan",
    "data": {
        "id": 26,
        "jenis_buah": "Apel",
        "gambar_url": null,
        "warna": {
            "r": 200,
            "g": 50,
            "b": 50,
            "rgb": "rgb(200, 50, 50)"
        },
        "ukuran": {
            "panjang": 7.5,
            "diameter": 8.0,
            "area": 5024
        },
        "tingkat_kematangan": 3,
        "label_kematangan": "Matang",
        "tekstur": "baik",
        "hasil_deteksi": true,
        "label_hasil": "Layak",
        "skor_kualitas": 88.5,
        "akurasi_model": 92.8,
        "catatan": "Apel merah segar dari kebun",
        "user": "Bagus",
        "created_at": "2026-04-29 02:45:30"
    }
}
```

---

#### 📜 Riwayat Pemeriksaan

| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| GET | `/api/riwayat` | ✅ | List riwayat pemeriksaan (paginated) |

**Query Parameters:**
- `jenis_buah_id` (optional) - Filter by jenis buah ID
- `hasil` (optional) - Filter by hasil (0=tidak layak, 1=layak)
- `kematangan` (optional) - Filter by tingkat kematangan (1/2/3)
- `page` (optional) - Pagination page number

**Example:**
```
GET /api/riwayat?jenis_buah_id=1&hasil=1&kematangan=3&page=1
Authorization: Bearer {token}
```

---

#### 🤖 Model AI/ML

| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| GET | `/api/model-ai` | ✅ | Info model AI/ML dan statistik performa |

**Response:**
```json
{
    "success": true,
    "message": "Data model AI/ML berhasil diambil",
    "data": {
        "model_info": {
            "nama": "FruitQuality AI Model",
            "versi": "1.0.0",
            "tipe": "Rule-Based Classification System",
            "deskripsi": "..."
        },
        "statistik_performa": {
            "total_prediksi": 25,
            "rata_akurasi": 88.9,
            "akurasi_tertinggi": 95.0,
            "akurasi_terendah": 82.0,
            "rata_skor_kualitas": 58.4
        },
        "distribusi_hasil": { ... },
        "distribusi_akurasi": { ... },
        "pembobotan": { ... },
        "threshold": { ... }
    }
}
```

---

### 📮 Testing dengan Postman/Thunder Client

#### Import Collection
File Postman Collection sudah disediakan di root project:
```
postman_collection.json
```

**Cara Import:**
1. Buka Postman/Thunder Client
2. Klik **Import**
3. Pilih file `postman_collection.json`
4. Collection akan otomatis ter-import dengan semua endpoint

#### Environment Variables
Collection sudah include 2 variables:
- `base_url` = `http://127.0.0.1:8000`
- `token` = (akan otomatis ter-set setelah login)

#### Flow Testing
1. **Login** → Endpoint `Auth > Login` akan otomatis menyimpan token
2. **Test Endpoints Lain** → Token otomatis digunakan di header
3. **Logout** → Revoke token

---

## Struktur Project

```
app/
├── Http/Controllers/
│   ├── DashboardController.php      # Web: Statistik dashboard
│   ├── JenisBuahController.php      # Web: CRUD jenis buah
│   ├── DeteksiController.php        # Web: Form deteksi + logika rule-based
│   ├── RiwayatController.php        # Web: Riwayat pemeriksaan + filter
│   ├── ModelAiController.php        # Web: Info model AI/ML
│   └── Api/
│       ├── AuthController.php       # API: Login/Logout token
│       ├── DashboardController.php  # API: Dashboard JSON
│       ├── JenisBuahController.php  # API: CRUD JSON
│       ├── DeteksiController.php    # API: Deteksi JSON
│       ├── RiwayatController.php    # API: Riwayat JSON
│       └── ModelAiController.php    # API: Model AI JSON
├── Models/
│   ├── User.php                     # + HasApiTokens trait
│   ├── JenisBuah.php
│   └── Pemeriksaan.php
database/
├── migrations/
│   ├── *_create_jenis_buahs_table.php
│   ├── *_create_pemeriksaans_table.php
│   └── *_create_personal_access_tokens_table.php  # Sanctum
├── seeders/
│   ├── DatabaseSeeder.php
│   ├── JenisBuahSeeder.php          # 10 jenis buah
│   └── PemeriksaanSeeder.php        # 25 data pemeriksaan dummy
routes/
├── web.php                          # Web routes (Blade)
├── api.php                          # API routes (JSON)
└── auth.php                         # Breeze auth routes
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
postman_collection.json              # Postman Collection untuk testing API
```

## Data Seeder

Aplikasi sudah dilengkapi data dummy untuk keperluan demo:

- **10 Jenis Buah:** Apel, Mangga, Jeruk, Pisang, Anggur, Semangka, Strawberry, Pepaya, Nanas, Durian
- **25 Data Pemeriksaan:** Variasi hasil layak/tidak layak dengan berbagai kombinasi kematangan, tekstur, warna, dan ukuran

Untuk mereset database dan mengisi ulang data dummy:

```bash
php artisan migrate:fresh --seed
```
