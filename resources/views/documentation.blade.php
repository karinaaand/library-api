<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dokumentasi Library API</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #172033;
            --muted: #5f6b7a;
            --line: #d9e0e8;
            --soft: #f6f8fb;
            --brand: #116a73;
            --brand-dark: #0a4e55;
            --accent: #b85c38;
            --code: #0f172a;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #ffffff;
            color: var(--ink);
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.65;
        }

        a {
            color: var(--brand-dark);
            font-weight: 700;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .topbar {
            border-bottom: 1px solid var(--line);
            background: #ffffff;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .nav {
            align-items: center;
            display: flex;
            gap: 16px;
            justify-content: space-between;
            margin: 0 auto;
            max-width: 1120px;
            padding: 14px 20px;
        }

        .brand {
            color: var(--ink);
            font-size: 18px;
            font-weight: 800;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            justify-content: flex-end;
        }

        .hero {
            background: linear-gradient(180deg, #f3fbfc 0%, #ffffff 100%);
            border-bottom: 1px solid var(--line);
        }

        .hero-inner {
            margin: 0 auto;
            max-width: 1120px;
            padding: 54px 20px 42px;
        }

        .eyebrow {
            color: var(--accent);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .08em;
            margin: 0 0 10px;
            text-transform: uppercase;
        }

        h1 {
            font-size: clamp(32px, 6vw, 58px);
            line-height: 1.05;
            margin: 0;
            max-width: 820px;
        }

        .lead {
            color: var(--muted);
            font-size: 19px;
            margin: 18px 0 0;
            max-width: 780px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .button {
            align-items: center;
            background: var(--brand);
            border-radius: 7px;
            color: #ffffff;
            display: inline-flex;
            min-height: 44px;
            padding: 10px 16px;
        }

        .button.secondary {
            background: #ffffff;
            border: 1px solid var(--line);
            color: var(--brand-dark);
        }

        main {
            margin: 0 auto;
            max-width: 1120px;
            padding: 34px 20px 56px;
        }

        section {
            border-bottom: 1px solid var(--line);
            padding: 30px 0;
        }

        section:last-child {
            border-bottom: 0;
        }

        h2 {
            font-size: 26px;
            line-height: 1.2;
            margin: 0 0 14px;
        }

        h3 {
            font-size: 18px;
            margin: 0 0 8px;
        }

        p {
            margin: 0 0 12px;
        }

        .muted {
            color: var(--muted);
        }

        .grid {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            margin-top: 16px;
        }

        .panel {
            background: var(--soft);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 16px;
        }

        .steps {
            counter-reset: step;
            display: grid;
            gap: 12px;
            margin-top: 16px;
        }

        .step {
            align-items: start;
            display: grid;
            gap: 12px;
            grid-template-columns: 34px 1fr;
        }

        .step::before {
            align-items: center;
            background: var(--brand);
            border-radius: 999px;
            color: #ffffff;
            content: counter(step);
            counter-increment: step;
            display: flex;
            font-size: 14px;
            font-weight: 800;
            height: 34px;
            justify-content: center;
            width: 34px;
        }

        code,
        pre {
            background: var(--code);
            color: #e5eef8;
            font-family: Consolas, Monaco, monospace;
        }

        code {
            border-radius: 5px;
            font-size: .94em;
            padding: 2px 6px;
        }

        pre {
            border-radius: 8px;
            overflow: auto;
            padding: 16px;
            white-space: pre-wrap;
        }

        table {
            border-collapse: collapse;
            margin-top: 16px;
            width: 100%;
        }

        th,
        td {
            border-bottom: 1px solid var(--line);
            padding: 12px 10px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: var(--soft);
        }

        .method {
            border-radius: 999px;
            color: #ffffff;
            display: inline-block;
            font-size: 12px;
            font-weight: 800;
            min-width: 58px;
            padding: 3px 8px;
            text-align: center;
        }

        .get { background: #2563eb; }
        .post { background: #16803c; }
        .put { background: #b45309; }
        .delete { background: #b42318; }

        .badge {
            background: #e7f3f4;
            border: 1px solid #b9dadd;
            border-radius: 999px;
            color: var(--brand-dark);
            display: inline-block;
            font-size: 12px;
            font-weight: 800;
            padding: 3px 8px;
        }

        .badge.public {
            background: #fff4e8;
            border-color: #f3c98f;
            color: #8a4b13;
        }

        .note {
            background: #fff9ed;
            border: 1px solid #f0d8a8;
            border-radius: 8px;
            margin-top: 16px;
            padding: 14px 16px;
        }

        @media (max-width: 720px) {
            .nav {
                align-items: flex-start;
                flex-direction: column;
            }

            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
            }

            thead {
                display: none;
            }

            tr {
                border: 1px solid var(--line);
                border-radius: 8px;
                margin-bottom: 12px;
                overflow: hidden;
            }

            td {
                border-bottom: 1px solid var(--line);
            }

            td:last-child {
                border-bottom: 0;
            }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <nav class="nav" aria-label="Navigasi dokumentasi">
            <a class="brand" href="{{ url('/') }}">Library API</a>
            <div class="nav-links">
                <a href="#mulai">Mulai</a>
                <a href="#alur">Alur</a>
                <a href="#endpoint">Endpoint</a>
                <a href="#filter">Filter</a>
                <a href="#response">Response</a>
                <a href="{{ url('/docs/api') }}">Docs Interaktif</a>
            </div>
        </nav>
    </header>

    <div class="hero">
        <div class="hero-inner">
            <p class="eyebrow">Dokumentasi Laravel</p>
            <h1>Panduan Library API untuk petugas perpustakaan</h1>
            <p class="lead">
                Halaman ini menjelaskan cara memakai API dengan bahasa sederhana: login dulu, pakai token, catat buku,
                catat anggota, proses pinjam, proses kembali, lalu bayar denda jika ada.
            </p>
            <div class="actions">
                <a class="button" href="{{ url('/docs/api') }}">Buka Docs Interaktif</a>
                <a class="button secondary" href="{{ url('/docs/api.json') }}">Lihat OpenAPI JSON</a>
            </div>
        </div>
    </div>

    <main>
        <section id="mulai">
            <h2>Cara Memakai API</h2>
            <p class="muted">
                API tidak selalu bisa dicoba lewat address bar browser. Untuk mengirim data seperti login atau tambah buku,
                gunakan halaman docs interaktif, Postman, Thunder Client, atau curl.
            </p>

            <div class="steps">
                <div class="step">
                    <div>
                        <h3>Login petugas</h3>
                        <p>Buka <code>POST /api/login</code>, lalu kirim email dan password.</p>
                    </div>
                </div>
                <div class="step">
                    <div>
                        <h3>Salin token</h3>
                        <p>Setelah login berhasil, salin isi <code>access_token</code>.</p>
                    </div>
                </div>
                <div class="step">
                    <div>
                        <h3>Pakai token untuk endpoint lain</h3>
                        <p>
                            Di Scramble, buka bagian authentication atau security, lalu tempel token dari login.
                            Jika mengisi header manual, pakai format <code>Bearer TOKEN_ANDA</code>.
                        </p>
                    </div>
                </div>
                <div class="step">
                    <div>
                        <h3>Refresh atau logout token</h3>
                        <p>
                            Pakai <code>POST /api/refresh</code> saat butuh token baru. Pakai
                            <code>POST /api/logout</code> saat petugas keluar dari sistem.
                        </p>
                    </div>
                </div>
                <div class="step">
                    <div>
                        <h3>Jalankan proses perpustakaan</h3>
                        <p>Masukkan buku, anggota, peminjaman, pengembalian, dan pembayaran denda.</p>
                    </div>
                </div>
            </div>

            <div class="grid">
                <div class="panel">
                    <h3>Akun contoh</h3>
                    <pre>{
  "email": "admin@library.test",
  "password": "password"
}</pre>
                </div>
                <div class="panel">
                    <h3>Format token manual</h3>
                    <pre>Authorization: Bearer TOKEN_ANDA</pre>
                </div>
            </div>

            <div class="note">
                <strong>Catatan Scramble:</strong>
                endpoint <code>/api/register</code> dan <code>/api/login</code> tidak butuh token.
                Endpoint lain memakai <code>bearerAuth</code>. Di halaman <code>/docs/api</code>, tempel token di bagian authentication/security.
            </div>
        </section>

        <section>
            <h2>Arti Method</h2>
            <p class="muted">Method adalah jenis aksi yang dikirim ke API.</p>
            <table>
                <thead>
                    <tr>
                        <th>Method</th>
                        <th>Artinya</th>
                        <th>Contoh di sistem ini</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="method get">GET</span></td>
                        <td>Melihat atau mengambil data.</td>
                        <td>Melihat daftar buku atau daftar anggota.</td>
                    </tr>
                    <tr>
                        <td><span class="method post">POST</span></td>
                        <td>Mengirim data baru.</td>
                        <td>Login, tambah buku, atau catat peminjaman.</td>
                    </tr>
                    <tr>
                        <td><span class="method put">PUT</span></td>
                        <td>Mengubah data yang sudah ada.</td>
                        <td>Mengubah data buku atau anggota.</td>
                    </tr>
                    <tr>
                        <td><span class="method delete">DELETE</span></td>
                        <td>Menghapus data.</td>
                        <td>Menghapus buku atau anggota jika belum punya riwayat.</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section id="alur">
            <h2>Alur Perpustakaan</h2>
            <div class="grid">
                <div class="panel">
                    <h3>1. Atur denda</h3>
                    <p>Tentukan lama pinjam, toleransi telat, dan denda per hari.</p>
                </div>
                <div class="panel">
                    <h3>2. Masukkan data</h3>
                    <p>Catat buku yang tersedia dan anggota perpustakaan.</p>
                </div>
                <div class="panel">
                    <h3>3. Catat pinjam</h3>
                    <p>Sistem mengurangi stok buku dan membuat batas tanggal kembali.</p>
                </div>
                <div class="panel">
                    <h3>4. Catat kembali</h3>
                    <p>Sistem menambah stok. Jika telat, denda dibuat otomatis.</p>
                </div>
                <div class="panel">
                    <h3>5. Bayar denda</h3>
                    <p>Petugas menandai denda sebagai lunas setelah anggota membayar.</p>
                </div>
                <div class="panel">
                    <h3>6. Lihat laporan</h3>
                    <p>Lihat ringkasan buku, anggota, pinjaman aktif, dan denda belum lunas.</p>
                </div>
            </div>
        </section>

        <section id="endpoint">
            <h2>Endpoint API</h2>
            <p class="muted">
                Daftar ini mengikuti route di <code>routes/api.php</code> dan dokumentasi interaktif Scramble.
                Kolom akses menunjukkan apakah endpoint butuh Bearer token atau tidak.
            </p>
            <table>
                <thead>
                    <tr>
                        <th>Method</th>
                        <th>Endpoint</th>
                        <th>Akses</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="method post">POST</span></td>
                        <td><code>/api/register</code></td>
                        <td><span class="badge public">Public</span></td>
                        <td>Register petugas baru dan langsung mendapatkan token.</td>
                    </tr>
                    <tr>
                        <td><span class="method post">POST</span></td>
                        <td><code>/api/login</code></td>
                        <td><span class="badge public">Public</span></td>
                        <td>Login petugas dan mendapatkan token.</td>
                    </tr>
                    <tr>
                        <td><span class="method get">GET</span></td>
                        <td><code>/api/me</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Melihat data petugas dari token yang sedang dipakai.</td>
                    </tr>
                    <tr>
                        <td><span class="method post">POST</span></td>
                        <td><code>/api/refresh</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Membuat token baru dan mencabut token lama.</td>
                    </tr>
                    <tr>
                        <td><span class="method post">POST</span></td>
                        <td><code>/api/logout</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Mencabut token yang sedang dipakai.</td>
                    </tr>
                    <tr>
                        <td><span class="method get">GET</span></td>
                        <td><code>/api/books</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Melihat daftar buku. Bisa pakai <code>search</code>, <code>availability</code>, <code>sort_by</code>, dan <code>per_page</code>.</td>
                    </tr>
                    <tr>
                        <td><span class="method post">POST</span></td>
                        <td><code>/api/books</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Menambah buku baru.</td>
                    </tr>
                    <tr>
                        <td><span class="method get">GET</span></td>
                        <td><code>/api/books/{book}</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Melihat detail buku berdasarkan ID.</td>
                    </tr>
                    <tr>
                        <td><span class="method put">PUT</span></td>
                        <td><code>/api/books/{book}</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Mengubah data buku berdasarkan ID.</td>
                    </tr>
                    <tr>
                        <td><span class="method delete">DELETE</span></td>
                        <td><code>/api/books/{book}</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Menghapus buku jika belum punya riwayat peminjaman.</td>
                    </tr>
                    <tr>
                        <td><span class="method get">GET</span></td>
                        <td><code>/api/members</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Melihat daftar anggota. Bisa difilter berdasarkan <code>search</code>, <code>status</code>, dan urutan.</td>
                    </tr>
                    <tr>
                        <td><span class="method post">POST</span></td>
                        <td><code>/api/members</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Menambah anggota baru.</td>
                    </tr>
                    <tr>
                        <td><span class="method get">GET</span></td>
                        <td><code>/api/members/{member}</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Melihat detail anggota, riwayat pinjaman, dan dendanya.</td>
                    </tr>
                    <tr>
                        <td><span class="method put">PUT</span></td>
                        <td><code>/api/members/{member}</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Mengubah data anggota berdasarkan ID.</td>
                    </tr>
                    <tr>
                        <td><span class="method delete">DELETE</span></td>
                        <td><code>/api/members/{member}</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Menghapus anggota jika belum punya riwayat peminjaman.</td>
                    </tr>
                    <tr>
                        <td><span class="method get">GET</span></td>
                        <td><code>/api/fine-settings/current</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Melihat aturan denda aktif.</td>
                    </tr>
                    <tr>
                        <td><span class="method get">GET</span></td>
                        <td><code>/api/fine-settings</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Melihat daftar aturan denda.</td>
                    </tr>
                    <tr>
                        <td><span class="method post">POST</span></td>
                        <td><code>/api/fine-settings</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Menambah aturan denda baru.</td>
                    </tr>
                    <tr>
                        <td><span class="method get">GET</span></td>
                        <td><code>/api/fine-settings/{fine_setting}</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Melihat detail aturan denda berdasarkan ID.</td>
                    </tr>
                    <tr>
                        <td><span class="method put">PUT</span></td>
                        <td><code>/api/fine-settings/{fine_setting}</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Mengubah aturan denda.</td>
                    </tr>
                    <tr>
                        <td><span class="method delete">DELETE</span></td>
                        <td><code>/api/fine-settings/{fine_setting}</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Menghapus aturan denda.</td>
                    </tr>
                    <tr>
                        <td><span class="method get">GET</span></td>
                        <td><code>/api/loans</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Melihat daftar peminjaman. Bisa difilter berdasarkan status, tanggal, anggota, dan buku.</td>
                    </tr>
                    <tr>
                        <td><span class="method post">POST</span></td>
                        <td><code>/api/loans</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Catat anggota meminjam buku.</td>
                    </tr>
                    <tr>
                        <td><span class="method get">GET</span></td>
                        <td><code>/api/loans/{loan}</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Melihat detail peminjaman berdasarkan ID.</td>
                    </tr>
                    <tr>
                        <td><span class="method post">POST</span></td>
                        <td><code>/api/loans/{loan}/return</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Catat pengembalian buku dan hitung denda jika telat.</td>
                    </tr>
                    <tr>
                        <td><span class="method delete">DELETE</span></td>
                        <td><code>/api/loans/{loan}</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Menghapus riwayat peminjaman yang sudah selesai.</td>
                    </tr>
                    <tr>
                        <td><span class="method get">GET</span></td>
                        <td><code>/api/fines</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Melihat daftar denda. Bisa difilter berdasarkan status, nominal, anggota, dan tanggal bayar.</td>
                    </tr>
                    <tr>
                        <td><span class="method get">GET</span></td>
                        <td><code>/api/fines/{fine}</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Melihat detail denda berdasarkan ID.</td>
                    </tr>
                    <tr>
                        <td><span class="method post">POST</span></td>
                        <td><code>/api/fines/{fine}/pay</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Tandai denda sebagai sudah dibayar.</td>
                    </tr>
                    <tr>
                        <td><span class="method get">GET</span></td>
                        <td><code>/api/reports/summary</code></td>
                        <td><span class="badge">Bearer</span></td>
                        <td>Lihat ringkasan kondisi perpustakaan.</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section id="filter">
            <h2>Filter, Search, Sort, dan Pagination</h2>
            <p class="muted">
                Filter dikirim sebagai query string di belakang URL. Parameter <code>per_page</code>
                dibatasi maksimal 100 data per halaman.
            </p>
            <table>
                <thead>
                    <tr>
                        <th>List</th>
                        <th>Parameter yang tersedia</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>GET /api/books</code></td>
                        <td><code>search</code>, <code>author</code>, <code>published_year</code>, <code>availability</code>, <code>sort_by</code>, <code>sort_dir</code>, <code>per_page</code></td>
                    </tr>
                    <tr>
                        <td><code>GET /api/members</code></td>
                        <td><code>search</code>, <code>status</code>, <code>sort_by</code>, <code>sort_dir</code>, <code>per_page</code></td>
                    </tr>
                    <tr>
                        <td><code>GET /api/fine-settings</code></td>
                        <td><code>is_active</code>, <code>sort_by</code>, <code>sort_dir</code></td>
                    </tr>
                    <tr>
                        <td><code>GET /api/loans</code></td>
                        <td><code>search</code>, <code>status</code>, <code>member_id</code>, <code>book_id</code>, <code>borrowed_from</code>, <code>borrowed_to</code>, <code>due_from</code>, <code>due_to</code>, <code>returned_from</code>, <code>returned_to</code>, <code>sort_by</code>, <code>sort_dir</code>, <code>per_page</code></td>
                    </tr>
                    <tr>
                        <td><code>GET /api/fines</code></td>
                        <td><code>search</code>, <code>status</code>, <code>member_id</code>, <code>loan_id</code>, <code>min_amount</code>, <code>max_amount</code>, <code>paid_from</code>, <code>paid_to</code>, <code>sort_by</code>, <code>sort_dir</code>, <code>per_page</code></td>
                    </tr>
                </tbody>
            </table>
            <pre>GET /api/books?search=laskar&availability=available&sort_by=title&sort_dir=asc&per_page=10

GET /api/members?search=budi&status=active&sort_by=name&sort_dir=asc

GET /api/loans?status=borrowed&borrowed_from=2026-05-01&borrowed_to=2026-05-31

GET /api/fines?status=unpaid&min_amount=2000&sort_by=amount&sort_dir=desc</pre>
        </section>

        <section id="response">
            <h2>Response Code</h2>
            <p class="muted">
                Response code ini juga muncul di Scramble. Tidak semua endpoint punya semua kode,
                tetapi inilah arti kode yang dipakai di API ini.
            </p>
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Arti</th>
                        <th>Contoh penyebab</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>200</code></td>
                        <td>Berhasil.</td>
                        <td>Data berhasil dilihat, diubah, dikembalikan, atau denda dibayar.</td>
                    </tr>
                    <tr>
                        <td><code>201</code></td>
                        <td>Data berhasil dibuat.</td>
                        <td>Register, tambah buku, tambah anggota, tambah aturan denda, atau catat peminjaman.</td>
                    </tr>
                    <tr>
                        <td><code>400</code></td>
                        <td>Request tidak bisa diproses.</td>
                        <td>Format JSON salah.</td>
                    </tr>
                    <tr>
                        <td><code>401</code></td>
                        <td>Belum login atau token tidak valid.</td>
                        <td>Token kosong, expired, sudah logout, atau sudah diganti lewat refresh.</td>
                    </tr>
                    <tr>
                        <td><code>404</code></td>
                        <td>Data tidak ditemukan.</td>
                        <td>ID buku, anggota, peminjaman, denda, atau aturan denda tidak ada.</td>
                    </tr>
                    <tr>
                        <td><code>405</code></td>
                        <td>Method salah.</td>
                        <td>Membuka endpoint <code>POST /api/login</code> langsung dari address bar browser.</td>
                    </tr>
                    <tr>
                        <td><code>422</code></td>
                        <td>Validasi gagal atau aturan bisnis tidak terpenuhi.</td>
                        <td>Email sudah dipakai, stok habis, anggota tidak aktif, atau buku sudah dikembalikan.</td>
                    </tr>
                    <tr>
                        <td><code>429</code></td>
                        <td>Terlalu banyak request.</td>
                        <td>Client mengirim terlalu banyak request dalam waktu singkat.</td>
                    </tr>
                    <tr>
                        <td><code>500</code></td>
                        <td>Error server.</td>
                        <td>Ada kesalahan yang tidak terduga di backend.</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section>
            <h2>Contoh Request Login</h2>
            <p class="muted">Contoh ini bisa dijalankan dari terminal Windows PowerShell.</p>
            <pre>Invoke-RestMethod -Uri http://127.0.0.1:8000/api/login `
  -Method Post `
  -ContentType "application/json" `
  -Body '{"email":"admin@library.test","password":"password"}'</pre>
        </section>

        <section>
            <h2>Docs Interaktif</h2>
            <p>
                Untuk mencoba endpoint langsung dari browser, buka
                <a href="{{ url('/docs/api') }}">/docs/api</a>. Halaman ini menyediakan tombol <strong>Try It</strong>
                untuk mengirim request tanpa membuat aplikasi frontend terlebih dahulu.
            </p>
        </section>
    </main>
</body>
</html>
