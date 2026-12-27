# NAPIRIPU

Platform e-commerce merchandise dan layanan *custom commission* berbasis **Laravel 12**, **Inertia.js**, **Vue 3**, dan **Tailwind CSS 4**, dilengkapi integrasi pembayaran **Midtrans**, pengiriman **Biteship**, caching **Redis**, serta ekspor laporan penjualan **PDF**.

## Fitur Utama

### Storefront & Pelanggan
- **Katalog & Penawaran:** Pencarian produk, filter kategori, *flash sale* dengan hitung mundur, *quick view*, wishlist, dan dukungan tema terang/gelap.
- **Keranjang & Checkout:** Validasi stok secara real-time, dukungan kode promo (persentase, nominal tetap, dan gratis ongkir) dengan batas kuota global maupun per akun.
- **Pembayaran (Midtrans):** Dukungan **QRIS** dan **BCA Virtual Account**, pembaruan status otomatis (*auto-polling* dengan penanganan *rate limit*), serta sinkronisasi via webhook.
- **Pengiriman (Biteship):** Pencarian area tujuan, perhitungan ongkir multi-kurir (JNE, J&T, SiCepat, AnterAja, POS), dan pelacakan resi langsung dari halaman pesanan.
- **Custom Commission:** Pengajuan komisi kustom dengan unggahan gambar referensi privat, permintaan revisi sesuai kuota, pembatalan, dan pengunduhan hasil akhir secara aman.
- **Akun Pelanggan:** Manajemen profil, nomor telepon, avatar, kata sandi, poin, serta riwayat pesanan dan komisi.

### Panel Admin
- **Dashboard & Analitik:** Ringkasan penjualan (WIB), grafik 7 hari, produk terlaris, dan laporan penjualan dengan ekspor **PDF (DomPDF)**.
- **Operasional Toko:** Manajemen produk & varian, kategori, kode promo, penyesuaian stok beserta riwayat inventaris, notifikasi admin, dan pengaturan profil toko.
- **Pesanan, Pembayaran & Pengiriman:** Verifikasi pembayaran, pembaruan status pesanan, booking penjemputan dan sinkronisasi tracking **Biteship**.
- **Pelanggan & Komisi:** Pengelolaan data pelanggan serta review, penetapan harga, dan unggah hasil *custom commission*.

### Keamanan & Keandalan
- Header keamanan (termasuk *Content Security Policy* berbasis *nonce*).
- *Rate limiting* granular pada autentikasi, keranjang, checkout, panggilan API eksternal, unggahan, ekspor PDF, dan webhook.
- Verifikasi tanda tangan (*signature verification*) untuk webhook Midtrans dan Biteship.
- Penyimpanan privat untuk berkas referensi dan hasil komisi yang hanya dapat diakses pemilik pesanan atau admin.

## Tech Stack

| Lapisan | Teknologi |
| --- | --- |
| Backend | PHP ^8.2, Laravel ^12.0, Inertia Laravel ^3.6, Ziggy ^2.6 |
| Frontend | Vue ^3.5, Inertia Vue3 ^3.10, Vite ^6.0, Vue I18n ^11 |
| Styling | Tailwind CSS ^4.0, Heroicons |
| Pembayaran | Midtrans (QRIS & BCA Virtual Account) |
| Pengiriman | Biteship API |
| Cache & PDF | Predis (Redis), Laravel DomPDF |
| Pengujian | PHPUnit ^11.5, Node.js Test Runner (`node --test`) |

## Prasyarat

- PHP >= 8.2 dengan ekstensi standar Laravel (`pdo`, `mbstring`, `openssl`, `fileinfo`, `gd`/`imagick`)
- Composer
- Node.js >= 20 & npm
- Database SQLite atau MySQL/MariaDB
- Redis *(opsional, direkomendasikan untuk produksi)*

## Instalasi Lokal

1. **Clone repositori**
   ```bash
   git clone https://github.com/Cyber-team12/napiripu.git
   cd napiripu
   ```

2. **Install dependensi backend & frontend**
   ```bash
   composer install
   npm install
   ```

3. **Buat file `.env` dan generate application key**
   Buat file `.env` di root proyek (lihat bagian [Konfigurasi Environment](#konfigurasi-environment)), lalu jalankan:
   ```bash
   php artisan key:generate
   ```

4. **Migrasi database & seeder awal**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
   > Seeder (`database/seeders/DatabaseSeeder.php`) mengisi kategori, katalog produk awal, dan akun administrator default. Segera ubah kata sandi admin sebelum digunakan di lingkungan produksi.

5. **Jalankan server pengembangan**
   ```bash
   composer run dev
   ```
   Atau jalankan secara terpisah:
   ```bash
   php artisan serve
   npm run dev
   ```

## Konfigurasi Environment

Contoh variabel environment utama di file `.env`:

```env
APP_NAME=NAPIRIPU
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000
TRUSTED_PROXIES=

# Database (sqlite atau mysql)
DB_CONNECTION=sqlite
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=napiripu
# DB_USERNAME=root
# DB_PASSWORD=

# Cache & Session (database, file, atau redis)
CACHE_STORE=database
SESSION_DRIVER=database
# REDIS_HOST=127.0.0.1
# REDIS_PASSWORD=null
# REDIS_PORT=6379

# Midtrans
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true

# Biteship
BITESHIP_API_KEY=
BITESHIP_BASE_URL=https://api.biteship.com/v1
BITESHIP_WEBHOOK_HEADER=X-Biteship-Signature
BITESHIP_WEBHOOK_SECRET=
BITESHIP_SHIPPER_NAME="NAPIRIPU Store"
BITESHIP_SHIPPER_PHONE=081234567890
BITESHIP_SHIPPER_EMAIL=napiripu.store@gmail.com
BITESHIP_ORIGIN_ADDRESS="Jl. Jend. Sudirman No. 1, Jakarta Pusat, DKI Jakarta"
BITESHIP_ORIGIN_POSTAL_CODE=10220
BITESHIP_ORIGIN_AREA_ID=
BITESHIP_COURIERS=jne,jnt,sicepat,anteraja,pos
```

> **Catatan:** Mode debug (`APP_DEBUG=true`) hanya aktif jika `APP_ENV=local`. Setel `TRUSTED_PROXIES` jika aplikasi berjalan di balik reverse proxy agar deteksi IP dan HTTPS bekerja akurat.

## Webhook & Perintah Artisan

- **Midtrans Webhook:** `POST /midtrans/webhook`
- **Biteship Webhook:** `POST /biteship/webhook`
- **Migrasi Aset Komisi ke Storage Privat:**
  ```bash
  php artisan commissions:privatize-assets --dry-run
  php artisan commissions:privatize-assets
  ```

## Pengujian & Build Produksi

```bash
# Menjalankan feature & unit test Laravel (PHPUnit)
php artisan test

# Menjalankan unit test frontend (Node test runner)
npm test

# Build aset frontend untuk produksi
npm run build
```

## Struktur Proyek

```text
app/
├── Console/Commands/    # Perintah Artisan kustom (privatize commission assets)
├── Http/
│   ├── Controllers/     # Controller storefront, webhook, dan panel admin
│   └── Middleware/      # AdminMiddleware, HandleInertiaRequests, SecurityHeadersMiddleware
├── Models/              # Eloquent models (Product, Order, Payment, Shipment, Commission, dll.)
├── Services/            # Integrasi Midtrans, Biteship, pembayaran, pengiriman, & analitik
└── Support/             # Helper cache, Ziggy aman, katalog & portofolio komisi
database/
├── migrations/          # Skema tabel & indeks transaksi
└── seeders/             # Seeder katalog produk dan akun admin awal
resources/
├── css/                 # Stylesheet Tailwind CSS 4
└── js/                  # Halaman Vue (Customer, Admin, Auth), komponen, composables, & utils
routes/
└── web.php              # Definisi rute storefront, admin, dan webhook
tests/
├── Feature/             # Feature test PHPUnit (checkout, Midtrans, Biteship, admin, keamanan)
└── js/                  # Pengujian logika frontend JavaScript
```

## Lisensi

Proyek ini dirilis di bawah lisensi [MIT](https://opensource.org/licenses/MIT).
