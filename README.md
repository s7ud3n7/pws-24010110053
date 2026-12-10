# REST API Wilayah — Province, City, District

Nama: M. Tomi Hidayat Akbar  
NIM: 24010110053  
Mata Kuliah: PWS Tugas 1 & 2

## Perhitungan Nomor Provinsi

Dua digit terakhir NIM: `53`

```
nomor provinsi = (53 mod 38) + 1 = 15 + 1 = 16
```

Provinsi ke-16 = **Banten**, dengan kode wilayah Kemendagri `36`.

## Isi Seeder

| Tabel | Jumlah | Keterangan |
|---|---|---|
| `provinces` | 3 | NTB, NTT (praktikum) dan BANTEN (provinsi tugas) |
| `cities` | 8 | seluruh kabupaten/kota Provinsi Banten |
| `districts` | 16 | 2 kecamatan untuk setiap kota |

## Menjalankan Proyek

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Sesuaikan `DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`
dengan MySQL lokal (database `webservice-laravel`).

## Daftar Endpoint

Semua URL diawali `/api` dan dikirim dengan header `Accept: application/json`.

### Province

| Method | URL | Status |
|---|---|---|
| GET | `/api/provinces` | 200 |
| POST | `/api/provinces` | 201 / 422 |
| GET | `/api/provinces/{province}` | 200 / 404 |
| PUT | `/api/provinces/{province}` | 200 / 422 |
| PATCH | `/api/provinces/{province}` | 200 / 422 |
| DELETE | `/api/provinces/{province}` | 204 / 409 |
| GET | `/api/provinces/{province}/cities` | 200 / 404 |

### City

| Method | URL | Status |
|---|---|---|
| GET | `/api/cities` | 200 |
| POST | `/api/cities` | 201 / 422 |
| GET | `/api/cities/{city}` | 200 / 404 |
| PUT | `/api/cities/{city}` | 200 / 422 |
| PATCH | `/api/cities/{city}` | 200 / 422 |
| DELETE | `/api/cities/{city}` | 204 / 409 |
| GET | `/api/cities/{city}/districts` | 200 / 404 |

### District

| Method | URL | Status |
|---|---|---|
| GET | `/api/districts` | 200 |
| POST | `/api/districts` | 201 / 422 |
| GET | `/api/districts/{district}` | 200 / 404 |
| PUT | `/api/districts/{district}` | 200 / 422 |
| PATCH | `/api/districts/{district}` | 200 / 422 |
| DELETE | `/api/districts/{district}` | 204 |
