# Integrasi Week 9 — Website UKM FDI

Folder ini mengadaptasi materi Week 9 (Laravel + CRUD + Database) ke website UKM FDI yang semula berupa HTML/CSS/JavaScript. Fitur yang dihubungkan ke database adalah **Program Kerja**. Halaman UKM FDI lainnya tetap dipertahankan sebagai halaman statis dan tidak diubah alur datanya.

## Pemetaan materi Week 9

| Materi | Implementasi UKM FDI |
|---|---|
| Laravel Application Structure | Controller, Model, Migration, View, Route |
| Route | `routes/web.php` |
| Model + Eloquent | `app/Models/Program.php` |
| Migration | `database/migrations/...create_programs_table.php` |
| Database | tabel `programs` |
| CRUD | `ProgramController` + Blade views |
| Demo | `/programs` |

## Struktur data Program Kerja

- `id`: primary key
- `title`: nama program kerja
- `division`: Pengurus Inti, PSDM, MENHAS, Organisasi, PKM, Prediksi
- `date`: tanggal program
- `status`: Coming Soon, Berjalan, Selesai
- `location`: lokasi kegiatan
- `description`: deskripsi program
- `created_at`, `updated_at`: timestamp Laravel

Kolom di atas mengikuti data yang sudah dipakai `program-kerja.js` pada project UKM FDI, sehingga konteks dan istilah aslinya tetap dipertahankan.

## Cara memasang ke Laravel

Project sumber awal adalah website statis, bukan instalasi Laravel. Karena itu, folder ini berisi file integrasi Week 9 yang dipasang ke kerangka Laravel baru.

1. Pastikan PHP, Composer, dan MySQL/MariaDB sudah terpasang.
2. Buat aplikasi Laravel baru:
   ```bash
   composer create-project laravel/laravel ukm-fdi-laravel
   ```
3. Salin isi folder `laravel-week9/app/` ke folder `ukm-fdi-laravel/app/`.
4. Salin `laravel-week9/database/migrations/` dan `laravel-week9/database/seeders/` ke folder `ukm-fdi-laravel/database/`.
5. Salin `laravel-week9/resources/views/programs/` ke `ukm-fdi-laravel/resources/views/programs/`.
6. Salin `laravel-week9/public/fdi/` ke `ukm-fdi-laravel/public/fdi/`. Folder ini berisi aset dan halaman asli UKM FDI agar tampilan Laravel menggunakan gaya website yang sama.
7. Tambahkan isi `laravel-week9/routes/web.php.snippet` ke `ukm-fdi-laravel/routes/web.php` (jangan menimpa route lain yang mungkin sudah ada).
8. Buat database MySQL, lalu atur `.env`, misalnya:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ukm_fdi
   DB_USERNAME=root
   DB_PASSWORD=
   ```
9. Jalankan migration dan data contoh:
   ```bash
   php artisan migrate
   php artisan db:seed --class=ProgramSeeder
   ```
10. Jalankan server:
    ```bash
    php artisan serve
    ```
11. Buka `http://127.0.0.1:8000/programs`.

## Pengujian CRUD

- **Create:** klik Tambah Program Kerja, isi form, lalu simpan.
- **Read:** daftar program ditampilkan dari tabel `programs` menggunakan `Program::query()`.
- **Update:** klik Edit pada salah satu baris, ubah data, lalu simpan perubahan.
- **Delete:** klik Hapus dan konfirmasi.
- Filter divisi dan status menggunakan query Eloquent.

## Catatan integrasi

- Halaman asli `program-kerja.html` dan file JavaScript aslinya tetap disimpan sebagai arsip/fallback. Untuk demonstrasi Week 9, gunakan route Laravel `/programs`, bukan membuka file HTML secara langsung.
- Data localStorage lama tidak otomatis dipindahkan ke MySQL. Seeder memasukkan enam contoh program yang sama dengan data awal pada `program-kerja.js`. Jika browser sudah memiliki perubahan lokal, ekspor/catat data tersebut sebelum mengganti sumber data ke database.
- Belum ada autentikasi/otorisasi admin pada tugas ini; tambahkan middleware sebelum aplikasi dipakai publik.
