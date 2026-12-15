# InventarisKu — Sistem Informasi Manajemen Inventaris Barang

Aplikasi web manajemen inventaris barang berbasis **Laravel 13** yang dikemas dan dijalankan menggunakan **Docker** dan **Docker Compose** untuk memenuhi ketentuan **UAP Praktikum Cloud Computing — Universitas Lampung**.

---

## Deskripsi & Tujuan Aplikasi

**InventarisKu** membantu pengelolaan data barang, kategori, supplier, dan pencatatan transaksi stok masuk/keluar secara terstruktur dengan pembagian hak akses berbasis peran (*Role-Based Access Control*):

- **Admin**: akses penuh terhadap Dashboard, Data Barang (CRUD), Kategori (CRUD), Supplier (CRUD), dan Transaksi Stok.
- **Petugas**: akses Dashboard, melihat Data Barang, serta mencatat dan melihat Transaksi Stok (masuk/keluar).

Tujuan utama aplikasi ini dalam konteks UAP Cloud Computing adalah mendemonstrasikan pengemasan (*containerization*) aplikasi web full-stack beserta database-nya menggunakan Docker sehingga dapat dijalankan secara konsisten di berbagai lingkungan.

---

## Teknologi yang Digunakan

- **Backend**: PHP 8.4 (Apache), Laravel Framework 13.17
- **Frontend**: Blade Template, Bootstrap 5.3, Bootstrap Icons, Tailwind CSS v4, Vite 8
- **Database**: MySQL 8.0
- **Containerization**: Docker (Multi-stage build: `node:22-alpine` + `php:8.4-apache`) & Docker Compose (`compose.yaml`)

---

## Gambaran Struktur Project

```text
ProjectUapCC/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Auth, Dashboard, Product, Category, Supplier, StockTransaction
│   │   ├── Middleware/       # EnsureUserHasRole (admin / petugas)
│   │   └── Requests/         # Form Request validation
│   └── Models/               # User, Product, Category, Supplier, StockTransaction
├── database/
│   ├── migrations/           # Skema tabel users, categories, suppliers, products, stock_transactions
│   └── seeders/              # DatabaseSeeder (akun demo & data awal)
├── docker/
│   ├── apache-vhost.conf     # Konfigurasi Apache DocumentRoot -> /var/www/html/public
│   └── entrypoint.sh         # Otomasi permission, APP_KEY, wait MySQL, migrate & seed
├── resources/
│   ├── css/                  # Asset CSS (Tailwind v4)
│   ├── js/                   # Asset JS
│   └── views/                # Halaman Blade (auth, dashboard, products, categories, suppliers, stock-transactions)
├── routes/
│   └── web.php               # Routing web & proteksi middleware auth/role
├── .dockerignore             # Pengecualian file saat Docker build context
├── .env.example              # Template konfigurasi environment Laravel
├── compose.yaml              # Orkestrasi service app (Laravel) & db (MySQL 8.0)
├── Dockerfile                # Multi-stage Docker image build
└── README.md                 # Dokumentasi project
```

---

## Persyaratan Menjalankan Aplikasi

Pastikan perangkat sudah terinstal:
- **Docker** (Docker Desktop untuk Windows/macOS atau Docker Engine untuk Linux)
- **Docker Compose** (`docker compose` v2+)
- **Git** (untuk clone repository)

---

## Konfigurasi Environment

Konfigurasi container sudah diatur melalui `compose.yaml` sehingga aplikasi dapat langsung dijalankan tanpa setup manual. Variabel utama yang digunakan:

| Variabel | Nilai Default di `compose.yaml` | Keterangan |
|---|---|---|
| `APP_URL` | `http://localhost:8000` | URL akses aplikasi |
| `DB_CONNECTION` | `mysql` | Driver database |
| `DB_HOST` | `db` | Nama service database di network Docker |
| `DB_PORT` | `3306` | Port internal MySQL |
| `DB_DATABASE` | `inventarisku` | Nama database |
| `DB_USERNAME` | `inventaris_user` | Username database |
| `DB_PASSWORD` | `inventaris_pass` | Password database |
| `RUN_SEEDER` | `true` | Menjalankan `DatabaseSeeder` otomatis saat startup |

Jika ingin menjalankan secara lokal tanpa Docker, salin `.env.example` menjadi `.env` lalu sesuaikan konfigurasi database Anda.

---

## Cara Build & Menjalankan Aplikasi dengan Docker

### 1. Clone Repository

```bash
git clone https://github.com/Nicholasdeva/ProjectUapCC.git
cd ProjectUapCC
```

### 2. Build Docker Image

Untuk membangun image aplikasi secara terpisah:

```bash
docker compose build
```

*(Opsional)* Jika ingin membangun image secara langsung dengan `docker build`:

```bash
docker build -t inventarisku-app:latest .
```

### 3. Menjalankan Container

Jalankan seluruh service (`app` dan `db`) di background:

```bash
docker compose up -d --build
```

Saat container pertama kali dijalankan, `docker/entrypoint.sh` akan otomatis:
1. Menyiapkan direktori `storage/` dan `bootstrap/cache/` beserta hak aksesnya.
2. Membuat file `.env` (dari `.env.example`) dan men-generate `APP_KEY` jika belum tersedia.
3. Menunggu service MySQL (`db`) siap menerima koneksi.
4. Menjalankan `php artisan migrate --force`.
5. Menjalankan `php artisan db:seed --force` (karena `RUN_SEEDER=true`).

### 4. Memeriksa Status & Log Container

```bash
docker compose ps
docker compose logs -f app
```

---

## Cara Mengakses Aplikasi

Setelah kedua container berstatus `running` / `healthy`, buka browser dan akses:

- **URL Aplikasi**: [http://localhost:8000](http://localhost:8000)

---

## Akun Demo

Database seeder otomatis membuat dua akun demo untuk pengujian:

| Role | Username | Password | Hak Akses |
|---|---|---|---|
| **Admin** | `admin` | `password` | Akses penuh (Barang, Kategori, Supplier, Transaksi Stok, Dashboard) |
| **Petugas** | `petugas` | `password` | Dashboard, Lihat Barang, Input & Lihat Transaksi Stok |

---

## Menjalankan Migration dan Seeder Secara Manual

Migration dan seeder sudah berjalan otomatis saat container dimulai. Jika perlu menjalankannya ulang secara manual di dalam container:

```bash
# Menjalankan migration
docker compose exec app php artisan migrate --force

# Menjalankan seeder
docker compose exec app php artisan db:seed --force

# Reset database dan seed ulang (hati-hati: menghapus seluruh data)
docker compose exec app php artisan migrate:fresh --seed --force
```

---

## Cara Menghentikan Container

Menghentikan container tanpa menghapus data database:

```bash
docker compose down
```

Menghentikan container sekaligus menghapus volume database (`db_data`) dan storage (`app_storage`):

```bash
docker compose down -v
```
