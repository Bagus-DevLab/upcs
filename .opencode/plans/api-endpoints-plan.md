# Plan: Menambahkan API Endpoints untuk Testing Postman/Thunder Client

## Status: READY TO EXECUTE

---

## Overview

Menambahkan REST API endpoints dengan autentikasi token (Laravel Sanctum) agar bisa ditest via Postman/Thunder Client. Semua response dalam format JSON.

---

## Step 1: Setup Sanctum (DONE - Sanctum sudah terinstall & migrasi sudah jalan)

Masih perlu:
- Tambah `HasApiTokens` trait ke `app/Models/User.php`
- Register `routes/api.php` di `bootstrap/app.php`

### File: `app/Models/User.php`
Tambahkan:
```php
use Laravel\Sanctum\HasApiTokens;
// di class:
use HasApiTokens, HasFactory, Notifiable;
```

### File: `bootstrap/app.php`
Tambahkan `api:` line:
```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',  // ← TAMBAH INI
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
```

---

## Step 2: Buat API Controllers (6 file baru)

### Folder: `app/Http/Controllers/Api/`

#### 2a. `Api/AuthController.php`
- `POST /api/login` → Validasi email+password, buat token, return token
- `POST /api/logout` → Revoke current token
- `GET /api/user` → Return authenticated user info

#### 2b. `Api/DashboardController.php`
- `GET /api/dashboard` → Return JSON statistik (total jenis buah, total pemeriksaan, layak/tidak layak, rata-rata akurasi, distribusi kematangan, 5 pemeriksaan terakhir, statistik per buah)

#### 2c. `Api/JenisBuahController.php`
- `GET /api/jenis-buah` → List semua + count pemeriksaan
- `POST /api/jenis-buah` → Store (validasi nama unique + deskripsi)
- `GET /api/jenis-buah/{id}` → Show detail + pemeriksaan terkait
- `PUT /api/jenis-buah/{id}` → Update
- `DELETE /api/jenis-buah/{id}` → Delete

#### 2d. `Api/DeteksiController.php`
- `POST /api/deteksi` → Store (validasi semua field, upload gambar, hitung kualitas rule-based, return hasil)
- `GET /api/deteksi/{id}` → Show detail pemeriksaan + relasi

#### 2e. `Api/RiwayatController.php`
- `GET /api/riwayat` → List pemeriksaan + filter (jenis_buah_id, hasil, kematangan) + pagination

#### 2f. `Api/ModelAiController.php`
- `GET /api/model-ai` → Return JSON info model (total prediksi, rata-rata/max/min akurasi, distribusi akurasi, distribusi hasil)

---

## Step 3: Buat `routes/api.php`

```php
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::apiResource('jenis-buah', JenisBuahController::class);
    Route::post('/deteksi', [DeteksiController::class, 'store']);
    Route::get('/deteksi/{deteksi}', [DeteksiController::class, 'show']);
    Route::get('/riwayat', [RiwayatController::class, 'index']);
    Route::get('/model-ai', [ModelAiController::class, 'index']);
});
```

---

## Step 4: Buat Postman Collection JSON

File: `postman_collection.json` di root project
- Berisi semua endpoint dengan contoh request body
- Variable `{{base_url}}` dan `{{token}}`

---

## Step 5: Update README.md

Tambahkan section:
- Dokumentasi API Endpoints (tabel)
- Cara testing dengan Postman
- Contoh request/response

---

## API Response Format

```json
{
    "success": true,
    "message": "...",
    "data": { ... }
}
```

---

## Endpoint Summary

| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| POST | /api/login | No | Login, dapat token |
| POST | /api/logout | Yes | Logout, revoke token |
| GET | /api/user | Yes | Info user login |
| GET | /api/dashboard | Yes | Statistik dashboard |
| GET | /api/jenis-buah | Yes | List jenis buah |
| POST | /api/jenis-buah | Yes | Tambah jenis buah |
| GET | /api/jenis-buah/{id} | Yes | Detail jenis buah |
| PUT | /api/jenis-buah/{id} | Yes | Update jenis buah |
| DELETE | /api/jenis-buah/{id} | Yes | Hapus jenis buah |
| POST | /api/deteksi | Yes | Submit deteksi |
| GET | /api/deteksi/{id} | Yes | Hasil deteksi |
| GET | /api/riwayat | Yes | Riwayat + filter |
| GET | /api/model-ai | Yes | Info model AI |
