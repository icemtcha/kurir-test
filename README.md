# Kurir Test

REST API sederhana berbasis Laravel untuk mengelola data kurir (nama, nomor HP, plat nomor, dan level). Mendukung pencarian multi-kata, filter berdasarkan level, sorting, dan pagination.

## Tech Stack

- **PHP** ^8.2
- **Laravel** ^12.0
- **Laravel Sanctum** ^4.0 (autentikasi API)
- **SQLite** (default database)
- **Pest** ^3.8 (testing)
- **Vite + Tailwind CSS** ^4.0 (asset frontend)

## Fitur

- CRUD data kurir (`create`, `read`, `update`, `delete`) via REST API
- Pencarian nama kurir dengan multi-keyword (`?search=budi agung`)
- Filter berdasarkan level, mendukung multi-value (`?level=1,3,5`)
- Sorting berdasarkan nama atau tanggal dibuat (`?sort=created_at`)
- Pagination otomatis (10 data per halaman)
- Validasi request menggunakan Form Request

## Struktur Data Kurir

| Kolom         | Tipe        | Keterangan                          |
|---------------|-------------|--------------------------------------|
| `nama`        | string      | Wajib, maks 255 karakter             |
| `handphone`   | string      | Wajib, maks 20 karakter              |
| `plat_nomor`  | string      | Opsional, maks 20 karakter           |
| `level`       | integer     | Wajib, nilai antara 1–5              |

## Instalasi

```bash
# Clone repository
git clone https://github.com/icemtcha/kurir-test.git
cd kurir-test

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Buat file database SQLite (jika belum ada)
touch database/database.sqlite

# Jalankan migrasi
php artisan migrate

# Build assets
npm run build
```

Atau jalankan sekaligus dengan:

```bash
composer run setup
```

## Menjalankan Aplikasi

```bash
composer run dev
```

Perintah ini menjalankan server Laravel, queue listener, dan Vite dev server secara bersamaan.

Aplikasi dapat diakses di `http://localhost:8000`.

## API Endpoints

Semua endpoint berada di bawah prefix `/api/kurirs`.

| Method   | Endpoint            | Deskripsi                        |
|----------|---------------------|-----------------------------------|
| `GET`    | `/api/kurirs`        | Menampilkan daftar kurir (dengan pagination) |
| `POST`   | `/api/kurirs`        | Menambahkan kurir baru            |
| `GET`    | `/api/kurirs/{id}`   | Menampilkan detail kurir          |
| `PUT`    | `/api/kurirs/{id}`   | Memperbarui data kurir            |
| `DELETE` | `/api/kurirs/{id}`   | Menghapus data kurir              |

### Query Parameters (untuk `GET /api/kurirs`)

- `search` — mencari berdasarkan nama (mendukung multi-kata, contoh: `?search=budi agung`)
- `level` — filter berdasarkan level, bisa lebih dari satu (contoh: `?level=1,3,5`)
- `sort` — urutkan berdasarkan `nama` (default) atau `created_at`

### Contoh Request

**Membuat kurir baru**
```bash
curl -X POST http://localhost:8000/api/kurirs \
  -H "Content-Type: application/json" \
  -d '{
    "nama": "Budi Agung",
    "handphone": "08123456789",
    "plat_nomor": "B 1234 XYZ",
    "level": 3
  }'
```

**Mencari kurir**
```bash
curl "http://localhost:8000/api/kurirs?search=budi&level=1,3&sort=created_at"
```

## Testing

Project ini menggunakan Pest untuk testing.

```bash
composer run test
```

atau

```bash
php artisan test
```

Test yang tersedia mencakup:
- Pembuatan kurir baru
- Update data kurir
- Penghapusan kurir
- Pencarian dengan multi-keyword

## Lisensi

Project ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
