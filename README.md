# Home Event

Platform web untuk mengumpulkan acara, artikel, dan berita singkat dalam satu tempat: daftar acara per kategori, halaman detail acara, artikel, bookmark, dan panel admin untuk mempublikasikan acara.

> **Catatan penting soal kode ini.** Ini **bukan** kode asli tugas PBW tahun 2024. Kode aslinya sudah tidak ada (yang tersisa di repo lama hanya file konfigurasi dan `homevent.sql`), jadi aplikasi ini **dibangun ulang dari desain Figma** proyek yang sama, dengan skema database yang tetap mengikuti `homevent.sql`.
>
> Desain: <https://www.figma.com/proto/GowtNzw6fpkx3dHAS5UEYP/PBW-Home-Event--Copy-?page-id=0%3A1&node-id=66-296>

## Yang ada di dalamnya

- **Home** — hero + pencarian, grid kategori ("Our Event"), daftar acara terbaru, artikel, testimoni.
- **Category** — grid kategori dan daftar acara, bisa difilter per kategori, tombol bookmark.
- **Detail acara** — judul, deskripsi, galeri, tombol Buy Now, link kembali.
- **Artikel** — daftar artikel dan halaman baca.
- **About Us** — deskripsi platform dan logo.
- **Login** dan **Bookmark** — bookmark hanya untuk user yang login.
- **Panel admin** (`/admin`) — CRUD acara, artikel, kategori, dan tombol publikasi acara (status `pending` → `published`). Hanya user dengan `role = admin`.

## Menjalankan

Butuh PHP 8.2+ dan Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Buka <http://localhost:8000>. Default-nya pakai SQLite, dan `database/database.sqlite` sudah ikut di repo dalam keadaan terisi data contoh, jadi tidak perlu menyiapkan database server.

Kalau mau mulai dari database kosong:

```bash
php artisan migrate:fresh --seed
```

Tidak perlu Node/npm: CSS-nya file statis di `public/css/app.css`.

## Akun demo

| Peran | Username (atau email) | Password |
| --- | --- | --- |
| Admin | `admin@homeevent.test` (nama tampilan `Kazutora18`) | `password` |
| User biasa | `tamu@homeevent.test` | `password` |

Ganti password-nya sebelum dipakai di publik.

## Pakai MySQL

Proyek aslinya memakai MySQL 8. Skemanya masih ada di `homevent.sql`.

1. Buat database `homevent`, lalu import: `mysql -u root homevent < homevent.sql`
2. Di `.env`, set `DB_CONNECTION=mysql` dan isi `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` (contohnya sudah ada di `.env.example`).
3. Jalankan `php artisan migrate --seed`.

Migration-nya ditulis supaya jalan di MySQL maupun SQLite.

## Struktur

```
app/Http/Controllers/       controller publik + Admin/
app/Models/                 Acara, Artikel, Bookmark, Kategori, TentangKami, User
database/migrations/        skema mengikuti homevent.sql
database/seeders/           data contoh dari desain
resources/views/            Blade: home, category, event, artikel, about, auth, admin
public/css/app.css          seluruh styling
public/img/                 gambar (diambil dari export desain)
```

## Lisensi

MIT.
