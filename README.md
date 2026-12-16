# SEHAT LAMPUNG

Platform independen untuk edukasi keamanan pangan dan produk kesehatan serta eksplorasi data publik di Provinsi Lampung. Situs ini **bukan website resmi BPOM** dan tidak menerbitkan hasil legalitas produk.

## Fitur

- Halaman publik: beranda, edukasi dengan pencarian/kategori, detail artikel, dashboard data, peta Leaflet, panduan cek produk, bantuan, dan metodologi.
- Dashboard berfilter tahun, kabupaten/kota, kategori, dan indikator; grafik tren serta ekspor CSV.
- Cek produk tidak membuat hasil legalitas: pencarian diteruskan ke informasi kanal resmi Cek BPOM.
- Feedback lokal berlabel independen, disimpan pada basis data situs ini, dan dapat ditinjau admin.
- Panel admin dengan login, hak akses admin, CRUD artikel/kategori/dataset/indikator/wilayah/sumber/admin/feedback, paginasi, pencarian, validasi, dan notifikasi.
- Impor CSV dengan validasi header dan baris, batas ukuran 10 MB / 10.000 baris, serta riwayat impor privat.
- Seeder berisi daftar wilayah, artikel edukatif, sumber, dan beberapa angka sintetis yang diberi label **DATA SIMULASI**. Nilai ini bukan hasil pengawasan.

## Persyaratan

- PHP 8.3 atau lebih baru dan ekstensi PDO MySQL (`pdo_mysql`); SQLite tersedia untuk pengujian.
- Composer 2.
- Node.js dan npm.
- MySQL 8+ (untuk pemakaian lokal/produksi).

## Instalasi lokal (Windows / Laragon)

1. Siapkan basis data MySQL:

   ```sql
   CREATE DATABASE sehat_lampung CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Dari root proyek, buat konfigurasi lokal dan kunci aplikasi:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. Sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`. Jangan masukkan kredensial ke Git.

4. Pasang dependensi, migrasikan, isi data awal, dan bangun aset:

   ```powershell
   composer install
   npm install
   php artisan migrate --seed
   npm run build
   ```

5. Buat akun administrator secara interaktif. Password tidak dicatat di source code:

   ```powershell
   php artisan admin:create
   ```

6. Jalankan aplikasi:

   ```powershell
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`. Panel admin tersedia pada `/admin/login`.

Untuk pengembangan aset secara langsung, jalankan `npm run dev` pada terminal terpisah dari `php artisan serve`.

> Jangan gunakan `migrate:fresh` pada basis data berisi data yang ingin dipertahankan; perintah tersebut menghapus semua tabel.

## Basis data

Migrasi Laravel menyediakan tabel autentikasi, cache, dan antrean. Migrasi platform menambahkan tabel berikut:

| Tabel | Tujuan |
| --- | --- |
| `users` | Akun dan status admin (`is_admin`); password di-hash Laravel. |
| `regions` | Kabupaten/kota, slug, tipe, kode opsional, titik representatif peta. |
| `categories` | Taksonomi artikel dan indikator. |
| `articles` | Artikel, kategori, penulis, status, dan waktu publikasi. |
| `datasets` | Dataset, sumber default, tahun, status, dan penanda data simulasi. |
| `indicators` | Kode, definisi, kategori, satuan, serta metode agregasi. |
| `indicator_values` | Nilai dengan relasi wajib ke indikator, dataset, periode, wilayah, satuan, definisi, sumber, dan status verifikasi. |
| `data_sources` | URL, deskripsi, lisensi/ketentuan, dan tanggal pemeriksaan sumber. |
| `import_histories` | Pengunggah, dataset, file privat, status, jumlah baris, dan catatan kesalahan. |
| `feedbacks` | Masukan untuk website independen ini. Bukan pengaduan BPOM. |

`indicator_values.verification_status` membedakan nilai `verified`, `unverified`, dan `simulated`. Dashboard publik hanya menampilkan data terbit berstatus `verified` atau `simulated`; data simulasi selalu diberi label. Data yang kosong tidak ditampilkan sebagai nol.

## Impor CSV

1. Buat dataset, indikator beserta kode, dan sumber data lewat admin.
2. Buka **Impor CSV**, pilih dataset, lalu unduh template.
3. Isi header persis seperti berikut:

   ```text
   indicator_code,region_slug,source_id,period_start,period_end,value,unit,definition,verification_status
   ```

4. `region_slug` harus sesuai slug wilayah terdaftar; `source_id` adalah ID pada pengelolaan sumber data. Tanggal memakai `YYYY-MM-DD`; status hanya `verified` atau `unverified`.
5. Baris valid diimpor dan baris bermasalah dicatat pada riwayat impor. Admin bertanggung jawab memastikan sumber dan status verifikasi benar sebelum menandai data `verified`.

File disimpan di disk privat Laravel, bukan pada direktori publik.

## Sumber data dan batas integrasi

Pemeriksaan akses dilakukan pada **16 Desember 2026** dari lingkungan pengembangan ini:

- [Portal data BPOM](https://data.pom.go.id/) — gagal di-resolve (DNS) dari lingkungan pemeriksaan; tidak ada API yang diintegrasikan.
- [WebGIS BPOM](https://gis.pom.go.id/) — halaman WebGIS dapat diakses, tetapi data batas/indikator belum diimpor.
- [BBPOM di Lampung](https://lampung.pom.go.id/) — portal resmi dapat diakses; laporan tahunan tertentu perlu dipilih dan diverifikasi sebelum diimpor.
- [Satu Data Lampung](https://opendata.lampungprov.go.id/) — portal dapat diakses; dataset keamanan pangan tertentu belum diverifikasi satu per satu.
- [BPS Provinsi Lampung](https://lampung.bps.go.id/) — portal publikasi dapat diakses; bukan sumber otomatis data hasil pengawasan BPOM.
- Pemeriksaan legalitas produk dilakukan pada [Cek BPOM](https://cekbpom.pom.go.id/), di luar aplikasi ini.

Integrasi API resmi tidak tersedia pada versi ini. Jangan menganggap angka contoh sebagai statistik Lampung; gunakan CSV hanya setelah sumber, definisi, periode, satuan, wilayah, dan statusnya dikonfirmasi. Titik peta bersifat representatif untuk kabupaten/kota, bukan lokasi pemeriksaan, batas administrasi, atau peta risiko. Tile peta menggunakan OpenStreetMap.

## Pengujian

Jalankan:

```powershell
php artisan test
npm run build
```

Suite fitur mencakup halaman publik, login dan otorisasi admin, CRUD kategori dan artikel, pencarian artikel, filter/ekspor dashboard, impor CSV dengan provenance dan baris invalid, serta validasi dan tinjauan feedback. Detail hasil terbaru dicatat pada bagian **Hasil pengujian** di bawah.

### Hasil pengujian

- `php artisan test --compact`: **11 tes lulus, 77 assertion** (SQLite in-memory), termasuk login/logout, hak akses, CRUD konten/dataset/indikator/admin, impor CSV parsial, filter/ekspor dashboard, pencarian artikel, dan validasi feedback.
- `npm run build`: berhasil membangun aset produksi.
- Browser pada lebar 390 px: beranda, data, peta, edukasi, cek produk, bantuan, dan login admin merespons HTTP 200 tanpa horizontal overflow; navigasi seluler berfungsi. Peta memuat 15 penanda wilayah dan grafik Chart.js terinisialisasi.
- Migrasi dan seeding SQLite lokal berhasil; `composer audit` tidak menemukan advisori keamanan.
- Server MySQL lokal tidak aktif saat pemeriksaan, sehingga migrasi MySQL belum dijalankan di lingkungan ini.

## Akun demo

Tidak ada kredensial demo statis yang disimpan di repository. Buat admin pertama dengan `php artisan admin:create`; simpan password hanya pada pengelola rahasia yang sesuai.
