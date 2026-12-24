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

## Tugas 3 — JWT dan Hak Akses

### Akun uji

| Email | Password | role |
|---|---|---|
| admin@example.com | admin123 | admin |
| operator@example.com | operator123 | operator |
| user@example.com | user123 | user |

### Tabel hak akses

| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET semua endpoint provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE /api/provinces | 401 | 403 | 403 | ✓ |
| POST, PUT, PATCH, DELETE /api/cities dan /api/districts | 401 | 403 | ✓ | ✓ |
| POST /api/cities/{id}/restore dan /api/districts/{id}/restore | 401 | 403 | 403 | ✓ |

### Gate

| Gate | Boleh untuk | Dipakai di |
|---|---|---|
| manage-provinces | admin | POST, PUT, PATCH, DELETE provinces |
| manage-regions | admin dan operator | POST, PUT, PATCH, DELETE cities dan districts |
| restore-regions | admin | POST restore cities dan districts |

### Endpoint restore

| Method | URL | Status |
|---|---|---|
| POST | `/api/cities/{id}/restore` | 200 / 401 / 403 / 404 / 409 |
| POST | `/api/districts/{id}/restore` | 200 / 401 / 403 / 404 / 409 |

### Contoh respons restore

Berhasil — `POST /api/cities/18/restore` dengan token admin (200):

```json
{
    "data": {
        "id": 18,
        "province_id": 6,
        "code": "99.99",
        "name": "Kota Uji",
        "province": {
            "id": 6,
            "code": "T3X",
            "name": "Provinsi Contoh",
            "created_at": "2026-12-24T02:14:04.000000Z",
            "updated_at": "2026-12-24T02:14:04.000000Z"
        },
        "created_at": "2026-12-24T02:14:04.000000Z",
        "updated_at": "2026-12-24T02:14:05.000000Z"
    }
}
```

Ditolak karena provinsinya sudah dihapus — `POST /api/cities/18/restore` dengan token admin (409):

```json
{
    "message": "Province is deleted."
}
```

Ditolak untuk operator — `POST /api/cities/{id}/restore` dengan token operator (403):

```json
{
    "message": "This action is unauthorized."
}
```

Data yang tidak ada atau masih aktif dibalas 404:

```json
{
    "message": "Data not found."
}
```

District mengikuti pola yang sama; bila kotanya sudah dihapus, pesannya `City is deleted.` (409).
