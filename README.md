# Website Yayasan Natural Kapital Indonesia (YNKI)

Portal web publik dan Content Management System (CMS) internal Yayasan Natural Kapital Indonesia (YNKI). Aplikasi ini berjalan menggunakan PHP 8.2, Laravel 11, MariaDB 10.11, Nginx, dan Docker Compose.

## Arsitektur Sistem

Aplikasi ini menggabungkan halaman Blade dinamis berbasis database dengan arsip artikel statis lama:

1. **Halaman publik (`resources/views/public/`)**: `HomeController`, `PageContentController`, dan `PublicArticleController` menyajikan halaman profil, program, portofolio, transparansi laporan, tim, galeri foto/video, serta artikel literasi. Halaman beranda memuat galeri mitra 3D WebGL melalui `public/assets/js/ynki-circular-gallery.js`.
2. **Handler fallback dan halaman 404 (`routes/web.php`, `resources/views/errors/404.blade.php`)**: Laravel melayani arsip HTML statis dari `resources/legacy_articles/` melalui rute kategori maupun `Route::fallback`, mempertahankan navigasi dan footer YNKI pada halaman error 404, serta mengembalikan HTTP `410 Gone` untuk URL lama (`/profil`, `/program`, `/kebijakan-privasi`).
3. **Panel admin CMS (`/admin/dashboard`)**: Dilindungi autentikasi di `/masuk`, middleware anti-cache `PreventBackHistory`, pengecekan role `EnsureUserRole`, dan pencatatan aktivitas ke tabel `activity_logs`.

## Role Pengguna dan Hak Akses

Akses dashboard admin dibagi menjadi tiga role melalui `App\Http\Middleware\EnsureUserRole`:

| Role | Label Sidebar | Modul yang Dapat Diakses |
|---|---|---|
| `superadmin` | YNKI Superadmin | Seluruh modul admin tanpa batasan |
| `editor` | YNKI Editor | Tim & Pengurus, Komponen LGOS, Portofolio, Artikel (8 kategori), Liputan Media, Story Foto & Video, Pesan Kontak, Ikut Serta |
| `finance` | YNKI Finance | Dokumen Transparansi & Keuangan, Pesan Kontak, Ikut Serta |

## Fitur Utama

### Publik Website

- Beranda (`/`) berisi profil yayasan, capaian program, serta galeri mitra 3D WebGL.
- Tentang Kami terdiri dari `/sejarah-visi-misi`, `/tim` (`/tim-ynki`), `/lgos`, `/portofolio` (beserta detail `/portofolio/{slug}`), dan `/transparansi` (`/annual-report`). Halaman `/tim` menampilkan foto anggota dalam rasio aslinya (`object-fit: contain`) tanpa efek zoom.
- Program Kami mencakup `/landscape-governance`, `/natural-capital`, `/sustainable-commodity`, `/landscape-intelligence`, dan `/institutional-partnership`.
- Dampak, Literasi, & Media mencakup `/dampak`, `/kisah-perubahan`, `/liputan-media`, `/news-features`, `/penelitian-laporan`, `/analisis-kebijakan`, `/perspektif-budaya`, `/perspektif-perempuan`, `/data-spasial-dan-gis`, `/story-foto-video`, dan pembaca artikel CMS di `/artikel-cms/{slug}`.
- Interaksi publik menyediakan formulir relawan/kemitraan di `/ikut-terlibat` (`/ikut-serta`) dan formulir pesan di `/kontak-kami` (`/hubungi-kami`). Rute `/donasi` diarahkan ke `/kontak-kami`.
- Peta situs XML tersedia di `/sitemap.xml`.

### Dashboard Admin CMS

- **Grafik views artikel per halaman**: Bar chart vertikal di dashboard (`superadmin` dan `editor`) merangkum total `views_count` dari seluruh artikel aktif yang dikelompokkan per kategori halaman, lengkap dengan tautan langsung ke daftar artikel tiap kategori.
- **Manajemen artikel dan nama penulis**: Mendukung 8 kategori artikel, editor teks Quill, unggah gambar sampul WebP dan lampiran PDF, serta field `author_name` yang tampil pada halaman publik dalam format `Nama Akun Role (Nama Penulis)`.
- **Story Foto & Video**: Formulir tambah dan edit foto mendukung unggah hingga 3 foto dokumentasi sekaligus ke dalam satu card galeri (`gallery_images`) dengan thumbnail switcher di halaman publik, atau unggah/tautan video (YouTube, Instagram, Facebook, TikTok, dan file MP4/WebM/MOV).
- **Manajemen Tim & Pengurus**: Form tambah anggota mengisi kolom urutan tampilan secara otomatis berdasarkan urutan tertinggi terakhir (`max(sort_order) + 1`) dan tetap dapat diedit manual.
- **Audit trail**: Dashboard mencatat aktivitas login, logout, pemblokiran percobaan masuk, serta perubahan data dengan pagination 10 baris per halaman dan normalisasi IP lokal/proxy.

## Menjalankan Aplikasi Secara Lokal

### Opsi 1: Docker Compose

Konfigurasi `docker-compose.yml` menjalankan empat service (`ynki-app` PHP-FPM 8.2, `ynki-nginx`, `ynki-db` MariaDB 10.11 pada container `ynki_mysql_db`, dan `ynki-pma`):

1. Jalankan container:
   ```bash
   docker compose up -d
   ```
2. Jalankan migrasi dan seeder bila database masih kosong:
   ```bash
   docker compose exec -T ynki-app php artisan migrate --seed
   ```
3. Akses layanan lokal:
   - Website: `http://localhost:8000`
   - Panel admin: `http://localhost:8000/masuk`
   - phpMyAdmin: `http://127.0.0.1:8080`

Karena `docker/php/local.ini` mengaktifkan `opcache.validate_timestamps = 0`, bersihkan cache view dan restart container PHP setelah mengubah file PHP atau Blade:

```bash
docker compose exec -T ynki-app php artisan view:clear
docker compose restart ynki-app
```

### Opsi 2: PHP Lokal Tanpa Docker

Prasyarat: PHP 8.2 dengan ekstensi `gd`, Composer, dan MariaDB/MySQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## Struktur Direktori Utama

```plaintext
naturalkapital/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/         # Dashboard, Artikel, Tim, LGOS, Portofolio, Transparansi, Media, Pesan, Partisipasi
│   │   │   ├── Auth/          # LoginController (/masuk, rate limit per IP, logout)
│   │   │   └── Public/        # HomeController, PageContentController, PublicArticleController, SitemapController
│   │   └── Middleware/        # EnsureUserRole.php, PreventBackHistory.php
│   └── Models/                # User, Article, ArticleCategory, MediaStory, TeamMember, ActivityLog, dll.
├── database/
│   ├── migrations/            # Skema tabel publik, CMS, audit log, dan kolom tambahan
│   └── seeders/               # DatabaseSeeder akun awal dan data contoh
├── docker/                    # Dockerfile PHP-FPM, local.ini, dan konfigurasi Nginx
├── docker-compose.yml         # Definisi service ynki-app, ynki-nginx, ynki-db, dan ynki-pma
├── public/
│   └── assets/                # CSS responsif, JS galeri WebGL/footer, dan gambar statis
├── resources/
│   ├── legacy_articles/       # Arsip artikel HTML statis lama
│   └── views/
│       ├── admin/             # Tampilan dashboard dan modul CRUD CMS
│       ├── auth/              # Halaman login (/masuk)
│       ├── errors/            # Halaman 404 kustom
│       ├── layouts/           # Master layout admin.blade.php dan app.blade.php
│       ├── pagination/        # Template pagination clearfix
│       └── public/            # Halaman publik website YNKI
└── routes/
    └── web.php                # Rute publik, rute /masuk, grup rute admin ber-role, dan fallback
```

## Identitas Visual dan Keamanan

- Palet warna menggunakan hijau `#117710` pada situs publik, `#0F5132` dan `#072214` pada panel admin, serta aksen `#FF8000` dengan tipografi `Montserrat` dan `Inter`.
- Login admin tersembunyi di `/masuk` (tidak ditautkan di navbar/footer publik), dibatasi 3 kali gagal per IP sebelum dikunci selama 5 menit (`RateLimiter`), serta dilindungi proteksi CSRF, header no-cache (`PreventBackHistory`), dan jaringan internal Docker untuk MariaDB.
