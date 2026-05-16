<?php

use Dedoc\Scramble\Http\Middleware\RestrictedDocsAccess;

return [
    'api_path' => 'api',
    'api_domain' => null,
    'export_path' => 'api.json',

    'info' => [
        'version' => env('API_VERSION', '1.0.0'),
        'description' => <<<'MARKDOWN'
Selamat datang di dokumentasi **Library API**.

Halaman ini dipakai untuk mencoba API perpustakaan. API ini bukan halaman web biasa, tetapi pintu untuk mengirim dan mengambil data perpustakaan.

## Cara Pakai Paling Mudah

1. Buka endpoint **POST /login**.
2. Klik tombol **Try It**.
3. Isi email dan password petugas.
4. Jalankan request, lalu salin nilai `access_token`.
5. Untuk endpoint lain, isi header `Authorization` dengan format:

```text
Bearer TOKEN_ANDA
```

Contoh:

```text
Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
```

## Akun Contoh

Seeder membuat akun petugas awal:

```json
{
  "email": "admin@library.test",
  "password": "password"
}
```

## Arti Method

| Method | Artinya untuk orang awam |
| --- | --- |
| GET | Melihat atau mengambil data |
| POST | Mengirim data baru, misalnya login, tambah buku, atau pinjam buku |
| PUT/PATCH | Mengubah data yang sudah ada |
| DELETE | Menghapus data |

## Alur Kerja Perpustakaan

1. Login sebagai petugas.
2. Atur aturan denda.
3. Masukkan data buku.
4. Masukkan data anggota.
5. Catat peminjaman buku.
6. Saat buku kembali, catat pengembalian.
7. Jika terlambat, sistem otomatis menghitung denda.
8. Jika anggota membayar, tandai denda sebagai lunas.

## Catatan Penting

- Endpoint **login** dan **register** tidak memakai token.
- Endpoint selain login/register memakai token di header `Authorization`.
- Jangan membuka `POST /login` langsung dari address bar browser, karena address bar selalu memakai GET.
- Gunakan tombol **Try It**, Postman, Thunder Client, atau aplikasi sejenis untuk mencoba API.
MARKDOWN,
    ],

    'ui' => [
        'title' => 'Panduan Library API',
        'theme' => 'light',
        'hide_try_it' => false,
        'hide_schemas' => false,
        'logo' => '',
        'try_it_credentials_policy' => 'include',
        'layout' => 'responsive',
    ],

    'servers' => [
        'Local' => 'api',
    ],

    'enum_cases_description_strategy' => 'description',
    'enum_cases_names_strategy' => false,
    'flatten_deep_query_parameters' => true,

    'middleware' => [
        'web',
        RestrictedDocsAccess::class,
    ],

    'extensions' => [
        App\OpenApi\BearerAuthOperationExtension::class,
        App\OpenApi\StandardApiResponsesOperationExtension::class,
    ],
];
