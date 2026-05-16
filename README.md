# Library API

REST API untuk sistem manajemen perpustakaan memakai Laravel, MySQL, JWT bearer token, dan Scramble untuk dokumentasi API.

## Fitur

- Login dan register petugas dengan JWT.
- CRUD buku dan anggota.
- Pengaturan aturan denda: lama pinjam, toleransi telat, dan denda per hari.
- Peminjaman buku dengan pengurangan stok otomatis.
- Pengembalian buku dengan penambahan stok otomatis.
- Perhitungan denda otomatis saat terlambat.
- Pencatatan pembayaran denda.
- Ringkasan laporan operasional.

## Setup

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Konfigurasi MySQL default ada di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_api
DB_USERNAME=root
DB_PASSWORD=
```

Seeder membuat akun awal:

```text
email: admin@library.test
password: password
```

## Dokumentasi API

Jalankan server, lalu buka:

```text
http://127.0.0.1:8000/dokumentasi
```

Dokumentasi interaktif Scramble tersedia di:

```text
http://127.0.0.1:8000/docs/api
```

Scramble juga menyediakan OpenAPI JSON:

```text
http://127.0.0.1:8000/docs/api.json
```

## Alur Pakai Singkat

1. `POST /api/login` untuk mendapatkan token.
2. Pakai token di header `Authorization: Bearer <token>`.
3. Tambahkan data buku dan anggota.
4. Atur denda di `/api/fine-settings`.
5. Buat peminjaman di `/api/loans`.
6. Kembalikan buku di `/api/loans/{loan}/return`.
7. Jika terlambat, sistem membuat denda otomatis.
8. Tandai denda lunas di `/api/fines/{fine}/pay`.

## Endpoint Utama

| Method | Endpoint | Keterangan |
| --- | --- | --- |
| POST | `/api/register` | Register petugas |
| POST | `/api/login` | Login petugas |
| POST | `/api/refresh` | Refresh token JWT |
| POST | `/api/logout` | Logout dan cabut token JWT |
| GET | `/api/me` | Data petugas login |
| GET/POST | `/api/books` | List dan tambah buku |
| GET/PUT/DELETE | `/api/books/{book}` | Detail, ubah, hapus buku |
| GET/POST | `/api/members` | List dan tambah anggota |
| GET/PUT/DELETE | `/api/members/{member}` | Detail, ubah, hapus anggota |
| GET | `/api/fine-settings/current` | Aturan denda aktif |
| GET/POST | `/api/fine-settings` | List dan tambah aturan denda |
| GET/PUT/DELETE | `/api/fine-settings/{fine_setting}` | Detail, ubah, hapus aturan |
| GET/POST | `/api/loans` | List dan catat peminjaman |
| GET/DELETE | `/api/loans/{loan}` | Detail dan hapus riwayat |
| POST | `/api/loans/{loan}/return` | Catat pengembalian |
| GET | `/api/fines` | List denda |
| GET | `/api/fines/{fine}` | Detail denda |
| POST | `/api/fines/{fine}/pay` | Tandai denda lunas |
| GET | `/api/reports/summary` | Ringkasan laporan |

## Contoh Request

Login:

```bash
curl -X POST http://127.0.0.1:8000/api/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"admin@library.test\",\"password\":\"password\"}"
```

Tambah buku:

```bash
curl -X POST http://127.0.0.1:8000/api/books ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer TOKEN_ANDA" ^
  -d "{\"title\":\"Laskar Pelangi\",\"author\":\"Andrea Hirata\",\"stock\":3}"
```

Tambah anggota:

```bash
curl -X POST http://127.0.0.1:8000/api/members ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer TOKEN_ANDA" ^
  -d "{\"name\":\"Budi\",\"email\":\"budi@example.test\",\"phone\":\"08123456789\"}"
```

Pinjam buku:

```bash
curl -X POST http://127.0.0.1:8000/api/loans ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer TOKEN_ANDA" ^
  -d "{\"member_id\":1,\"book_id\":1}"
```

Kembalikan buku:

```bash
curl -X POST http://127.0.0.1:8000/api/loans/1/return ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer TOKEN_ANDA"
```

## Contoh Filter dan Pagination

```text
GET /api/books?search=laskar&availability=available&sort_by=title&sort_dir=asc&per_page=10
GET /api/members?search=budi&status=active&sort_by=name&sort_dir=asc
GET /api/loans?status=borrowed&borrowed_from=2026-05-01&borrowed_to=2026-05-31
GET /api/fines?status=unpaid&min_amount=2000&sort_by=amount&sort_dir=desc
```

Token lama akan tidak valid setelah `POST /api/refresh` atau `POST /api/logout`.
