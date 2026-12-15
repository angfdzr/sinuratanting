# Sinuratanting

Website profil dan layanan **VTS (Vessel Traffic Service) Merak**, lengkap dengan panel admin untuk mengelola isi website tanpa mengubah kode.

![Halaman Home](docs/screenshots/home.png)

## Fitur

**Halaman publik**

- Profil: sejarah, visi dan misi, tugas dan fungsi, serta struktur organisasi
- Dasar hukum: regulasi, manual, dan standar, dikelompokkan per kategori
- Publikasi: area pelayanan, informasi cuaca, tata cara, syarat layanan, dan berita
- Pelayanan: PNBP rambu dan dokumen SOP
- Produk dan kontak, termasuk peta lokasi

**Panel admin**

- Login dan ganti password
- Dashboard ringkasan data dan kelengkapan konten
- Kelola visi misi, struktur, dokumen dasar hukum, area pelayanan, tata cara, syarat layanan, PNBP, SOP, kontak, sosial media, gambar, dan video

| Dashboard admin | Kelola kontak |
| --- | --- |
| ![Dashboard](docs/screenshots/dashboard.png) | ![Kontak](docs/screenshots/kontak.png) |

## Teknologi

- Laravel 13 (PHP 8.4.1 atau lebih baru)
- Blade, Vite, dan Tailwind CSS 4
- AdminLTE untuk panel admin
- SQLite (bawaan) atau MySQL
- Docker dan Cloudflare Tunnel (opsional)

## Instalasi

Prasyarat: PHP 8.4.1+, Composer, Node.js, dan Git.

```bash
git clone https://github.com/angfdzr/sinuratanting.git
cd sinuratanting
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka `http://localhost:8000`. Halaman admin ada di `/login`. Akun awal dibuat oleh `database/seeders/DatabaseSeeder.php`, jadi atur kredensialnya sendiri dan ganti password setelah login pertama.

## Docker

```bash
docker compose up -d --build
docker compose exec app php artisan migrate --force
docker compose exec app php artisan storage:link
```

Isi `.env` dengan `APP_KEY`, `DB_*`, `DB_ROOT_PASSWORD`, dan `TUNNEL_TOKEN`. Untuk produksi gunakan `APP_ENV=production` dan `APP_DEBUG=false`.

## Struktur singkat

| Folder | Isi |
| --- | --- |
| `app/Http/Controllers` | Logika halaman admin dan publik |
| `app/Models` | Model data |
| `resources/views` | Tampilan Blade (publik, admin, komponen) |
| `routes/web.php` | Daftar rute |
| `database/migrations` | Struktur tabel |

## Catatan

- Halaman Sejarah, Tugas dan Fungsi, Informasi Cuaca, Berita, dan Produk ditulis langsung di berkas Blade pada `resources/views/Users`.
- Dokumen dasar hukum hanya tampil di halaman publik untuk kategori dengan ID 1, 3, 5, 6, dan 9.
- Panduan penggunaan lengkap tersedia di manual book proyek ini.

## Kontribusi

Saran dan perbaikan dipersilakan lewat issue atau pull request.
