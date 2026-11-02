# Product Requirements Document (PRD): Sistem Informasi Penjualan Napiripu (K-PopMerch Store)

| Informasi Dokumen | Detail |
| :--- | :--- |
| **Nama Produk** | Napiripu (Sistem Informasi Penjualan *Merchandise Fanmade* K-Pop & *Custom Commission* Berbasis Web) |
| **Versi Dokumen** | 2.0 (Spesifikasi Awal + Integrasi Tampilan UI/UX) |
| **Metode Pengembangan** | Kerangka Kerja Capstone ($11\text{ Tahap}$) & *Waterfall Iteratif* |
| **Target Pengguna** | *Customer* (Pelanggan Domestik) & *Owner/Admin* Napiripu |

---

## 1. Ringkasan Eksekutif (Executive Summary)

**Napiripu** adalah usaha kreatif yang menjual berbagai *merchandise fanmade* K-Pop seperti *keychain*, *sticker*, *carabiner*, *photocard holder*, *pin*, *pouch*, *lanyard*, dan tas laptop, serta melayani pemesanan kustom (*Commission / Custom Order*). Sebelumnya, operasional penjualan dilakukan secara terpisah melalui Shopee, media sosial, Google Form, pembuatan *invoice* manual, dan pencatatan di Microsoft Excel. Kondisi tersebut berisiko menimbulkan kendala pesanan tidak tercatat, formulir tidak terkirim, serta duplikasi data stok dan transaksi.

Dokumen ini mendefinisikan spesifikasi teknis dan antarmuka untuk pengembangan **Sistem Informasi Penjualan Berbasis Web Napiripu (K-PopMerch Store)** yang mengintegrasikan pengelolaan katalog produk, pencarian cepat, keranjang belanja, *checkout* dengan *payment gateway* otomatis, perhitungan ongkos kirim domestik, pengajuan *Commission/Custom Order*, serta *dashboard* analitik penjualan bagi *Owner/Admin*.

---

## 2. Tujuan Produk (Product Objectives)

* **Sentralisasi Penjualan & Pesanan:** Menggantikan ketergantungan pada Google Form dan pencatatan manual di Excel dengan sistem terpusat yang mencatat pesanan produk reguler maupun *Commission* secara otomatis.
* **Otomatisasi Transaksi & Logistik:** Menyediakan fitur pembayaran digital otomatis melalui integrasi **Midtrans** (QRIS, kartu debit, *virtual account*) serta perhitungan ongkos kirim domestik dan pelacakan resi otomatis melalui **Biteship**.
* **Kemudahan Eksplorasi Katalog:** Mempercepat pencarian dan penyaringan (*filtering*) produk *merchandise* berdasarkan kata kunci maupun kategori menggunakan mesin pencari **Meilisearch**.
* **Pengelolaan *Commission* Terstruktur:** Menyediakan alur khusus bagi pelanggan untuk mengajukan pesanan kustom beserta spesifikasi dan gambar referensi yang dapat ditinjau kelayakan serta harganya oleh *Owner/Admin*.
* **Perlindungan Karya Orisinal (Kebijakan Non-AI):** Menjamin keamanan kekayaan intelektual dengan memastikan seluruh karya/ilustrasi orisinal milik *Owner* maupun gambar referensi milik *Customer* dikelola secara manual dan **tidak dimasukkan ke dalam AI** untuk diproses.

---

## 3. Pengguna & Persona (Target Users)

1. **Customer (Pelanggan)**
   * **Profil:** Penggemar K-Pop dan pembeli umum di Indonesia yang ingin membeli *merchandise fanmade* siap pakai (*ready stock* / *pre-order*) atau memesan desain kustom (*Commission*).
   * **Kebutuhan:** Antarmuka katalog yang menarik dan responsif, tersedia dalam dwibahasa (Bahasa Indonesia & Bahasa Inggris) dengan transaksi menggunakan mata uang Rupiah ($\text{IDR}$), proses *checkout* yang praktis, serta transparansi status pesanan dan *commission*.
2. **Owner / Admin (Pemilik Usaha Napiripu)**
   * **Profil:** Pengelola utama operasional toko Napiripu.
   * **Kebutuhan:** *Dashboard* administrasi yang ringkas untuk mengelola produk, memantau stok secara *real-time*, memverifikasi pembayaran dan pengiriman, meninjau pengajuan *Commission*, mengelola kode promo, serta melihat laporan produk terlaris.

---

## 4. Alat dan Teknologi yang Digunakan (Tech Stack)

Spesifikasi teknologi sistem mengacu pada arsitektur *modern web application* sebagai berikut:

| Kategori | Alat / Teknologi | Fungsi / Peruntukan | Rumpun |
| :--- | :--- | :--- | :--- |
| **Bahasa Pemrograman** | PHP, JavaScript, SQL | Pengembangan logika *backend*, interaktivitas antarmuka sisi klien (*client-side*), serta pengelolaan dan kueri basis data. | TI / SI |
| **Frontend Framework** | Vue.js, Tailwind CSS | Pembangunan antarmuka pengguna (*Customer* dan *Owner/Admin*) yang interaktif, responsif, mendukung tampilan dwibahasa (Indonesia dan Inggris), serta konsistensi tata letak komponen visual. | SI / TI |
| **Backend & Service** | Laravel, Midtrans, Biteship, Meilisearch | Manajemen logika bisnis dan RESTful API, autentikasi serta otorisasi pengguna (Laravel), integrasi *payment gateway* untuk transaksi QRIS dan kartu debit (Midtrans), perhitungan ongkos kirim domestik dan pelacakan pengiriman otomatis (Biteship), serta mesin pencari produk (*search engine*) yang cepat dan relevan pada katalog (Meilisearch). | TI |
| **Basis Data** | MySQL, Redis (*Caching / In-Memory*) | Penyimpanan data relasional terstruktur (data pengguna, produk, pesanan, *commission*, pembayaran, dan pengiriman) pada MySQL, serta manajemen *caching*, sesi, dan antrean proses (*queue*) untuk optimasi latensi kueri menggunakan Redis. | SI |
| **Perancangan & Modeling** | Figma, Draw.io | Pembuatan desain antarmuka pengguna (*wireframing* dan *prototyping* UI/UX) secara manual menggunakan Figma, serta pemodelan diagram alur proses, *Use Case Diagram*, dan *Entity Relationship Diagram* (ERD) menggunakan Draw.io. | SI / TI |
| **Pengujian & DevOps** | Postman, Cypress, Docker, Git / GitHub | Pengujian *endpoint* API dan integrasi layanan eksternal (Postman), pengujian fungsional otomatis *end-to-end* pada antarmuka web (Cypress), standardisasi lingkungan pengembangan melalui kontainerisasi (Docker), serta manajemen versi kode program dan kolaborasi tim (Git / GitHub). | SEMUA |

---

## 5. Struktur Basis Data (Database Entities)

Basis data relasional (**MySQL**) dirancang mencakup $11\text{ entitas}$ utama untuk mendukung seluruh proses bisnis Napiripu:

1. **`Users`**: Menyimpan data akun, profil, dan hak akses pengguna (*Customer* dan *Owner/Admin*).
2. **`Categories`**: Menyimpan kategori *merchandise* (*keychain*, *sticker*, *carabiner*, *photocard holder*, *pin*, *pouch*, *lanyard*, tas laptop, dll.).
3. **`Products`**: Menyimpan nama, deskripsi, harga ($\text{IDR}$), stok, foto produk, dan status ketersediaan.
4. **`Carts` & `Cart Items`**: Menyimpan data keranjang belanja aktif dan rincian produk serta kuantitas yang dipilih *Customer*.
5. **`Orders` & `Order Items`**: Menyimpan data transaksi pesanan pelanggan, total harga, serta rincian item yang dibeli.
6. **`Payments`**: Menyimpan informasi transaksi pembayaran dari *webhook* Midtrans (metode pembayaran, nominal, waktu, dan status transaksi).
7. **`Shipments`**: Menyimpan informasi pengiriman domestik dari Biteship (alamat tujuan, kurir, ongkos kirim, nomor resi, dan status pelacakan).
8. **`Commissions`**: Menyimpan data pengajuan pesanan kustom (jenis produk, jumlah, spesifikasi detail, berkas gambar referensi, estimasi harga yang ditetapkan *Admin*, dan status peninjauan/pengerjaan).
9. **`Promotions`**: Menyimpan informasi promosi, kode diskon/voucer, masa berlaku, dan potongan harga.
10. **`Reviews`**: Menyimpan ulasan teks dan penilaian bintang (*rating* $1 - 5$) dari pelanggan terhadap produk yang telah selesai dipesan.
11. **`Notifications`**: Menyimpan riwayat notifikasi status pesanan, pembayaran, pengiriman, dan pembaruan status *Commission* kepada pengguna.

---

## 6. Alur Kerja Sistem (System Workflow)

### 6.1. Alur Pembelian Produk Reguler (*Customer*)
1. *Customer* membuka situs web Napiripu, menjelajahi katalog, atau mencari produk menggunakan fitur pencarian cepat (**Meilisearch**) dan filter kategori.
2. *Customer* memilih produk, melihat detail stok dan ulasan, lalu menambahkan produk ke keranjang belanja (*Cart*).
3. Pada halaman *Checkout*, *Customer* mengisi alamat pengiriman domestik, memilih layanan kurir (**Biteship**), dan memasukkan kode promosi jika ada.
4. *Customer* menyelesaikan pembayaran melalui integrasi **Midtrans** (QRIS / Debit / Transfer).
5. Sistem memperbarui status pembayaran secara otomatis, mengurangi stok produk, mengirimkan notifikasi, dan menyediakan fitur pelacakan resi hingga pesanan tiba dan dapat diberi ulasan (*Review*).

### 6.2. Alur Pengajuan *Commission / Custom Order*
1. *Customer* membuka halaman **Commission / Custom Order**, lalu mengisi formulir pengajuan (jenis produk, jumlah pesanan, detail spesifikasi, informasi tambahan, serta mengunggah gambar referensi).
2. Data masuk ke *Dashboard Owner/Admin* dengan status `Menunggu Peninjauan`.
3. *Owner/Admin* memeriksa spesifikasi dan gambar referensi secara manual (tanpa pemrosesan AI), lalu menentukan kelayakan pesanan:
   * Jika **Disetujui**, *Admin* menetapkan harga, estimasi waktu, dan ketentuan pengerjaan.
   * Jika **Ditolak / Revisi**, *Admin* memberikan catatan alasan kepada *Customer*.
4. *Customer* menerima notifikasi persetujuan, melakukan pembayaran melalui **Midtrans**, dan memantau progres pengerjaan hingga produk dikirim melalui **Biteship**.

---

## 7. Spesifikasi Desain & Antarmuka Pengguna (UI/UX)

Bagian ini mengadaptasi standar tampilan visual dan tata letak sistem ke dalam dua antarmuka utama aplikasi web **Napiripu** (*Storefront Customer* dan *Dashboard Owner/Admin*).

### 7.1. Filosofi Desain & Identitas Visual

#### A. Arah Estetika: *"High-Clarity Minimalism & Playful Merch Storefront"*
Desain antarmuka Napiripu menggabungkan tata letak yang bersih, rapi, dan terstruktur dengan kemudahan navigasi bagi pembeli *merchandise* K-Pop serta kejelasan informasi pada *dashboard* pengelolaan toko.
* **Prinsip Utama:** *Zero Cognitive Load* pada halaman belanja *Customer* (alur pencarian produk, *checkout*, dan formulir *Commission* yang intuitif tanpa membingungkan pengguna) dan *Actionable Data Density* untuk *Owner/Admin* (ringkasan penjualan, stok, dan antrean *commission* mudah dipindai dalam satu pandangan).

#### B. Palet Warna (Color Palette)
Menggunakan latar belakang terang (*Light Mode Default*) agar foto warna-warni *merchandise fanmade* K-Pop tampil menonjol dan akurat, serta menjaga keterbacaan tabel transaksi pada layar *Admin*.

| Peran Warna | Nama Warna | Kode Hex | Penggunaan Spesifik pada Web Napiripu |
| :--- | :--- | :--- | :--- |
| **Background Utama** | *Alabaster Light* | `#F8FAFC` | Latar belakang halaman katalog *Customer* dan area kerja *Dashboard Admin*. |
| **Permukaan / Kartu** | *Pure White* | `#FFFFFF` | Latar belakang kartu produk (*product card*), modal *checkout*, formulir *commission*, dan kartu metrik *Admin*. |
| **Warna Primer** | *Primary Sky Blue* | `#0284C7` | Tombol aksi utama (*Add to Cart*, *Checkout*, *Submit Commission*), navigasi aktif, dan indikator progres pesanan. |
| **Warna Sekunder** | *Calm Teal* | `#0D9488` | Aksen pendukung, *badge* kategori produk, dan penanda fitur *Custom Commission*. |
| **Status: Berhasil / Selesai** | *Vitality Emerald* | `#10B981` | Status pembayaran `Lunas` (Midtrans), pesanan `Selesai`, stok `Tersedia`, dan *Commission* `Disetujui`. |
| **Status: Menunggu / Proses** | *Caution Amber* | `#F59E0B` | Status pembayaran `Pending`, pesanan `Dikemas/Dikirim`, stok `Menipis`, atau *Commission* `Menunggu Peninjauan`. |
| **Status: Batal / Habis** | *Urgent Coral Red* | `#EF4444` | Status pesanan `Dibatalkan`, pembayaran `Gagal/Kedaluwarsa`, stok `Habis`, atau *Commission* `Ditolak`. |
| **Teks Utama** | *Deep Slate* | `#0F172A` | Judul produk, harga Rupiah ($\text{Rp}$), total tagihan, dan metrik utama *dashboard*. |
| **Teks Sekunder** | *Muted Slate* | `#475569` | Deskripsi produk, label kategori, estimasi kurir Biteship, dan keterangan waktu transaksi. |

#### C. Tipografi & Keterbacaan (Typography)
* **Font Utama (UI & Katalog):** **Plus Jakarta Sans** atau **Inter** (Sans-serif modern dengan keterbacaan tinggi di perangkat *mobile* maupun *desktop*).
* **Font Angka, Harga & Nomor Resi:** **JetBrains Mono** atau **Roboto Mono** (atau mengaktifkan fitur CSS `font-variant-numeric: tabular-nums` pada Inter). *Alasan:* Agar tampilan nominal harga Rupiah ($\text{Rp}$), kuantitas stok, kode promo, dan perhitungan ongkos kirim sejajar secara vertikal dan tidak bergeser saat nilainya berubah.
* **Skala Ukuran Teks:**
  * *Heading* Utama / *Hero Banner*: $28\text{px} - 36\text{px}$ (*Bold*).
  * Judul Bagian & Nama Produk Utama: $20\text{px} - 24\text{px}$ (*Semi-Bold*).
  * Teks Isi / Deskripsi / Tabel: $14\text{px} - 16\text{px}$ (*Regular/Medium*).

---

### 7.2. Arsitektur Informasi & Tata Letak (Layout System)

Sistem antarmuka Vue.js + Tailwind CSS dibagi menjadi **Dual-Interface Berdasarkan Peran (RBAC)**:

1. **Antarmuka *Customer Storefront* (Responsif *Mobile-First* & *Desktop*):**
   * **Navigasi Atas (*Sticky Navbar*):** Berisi Logo Napiripu, bilah pencarian instan (*Meilisearch Search Bar*), menu Katalog, menu **Commission Order**, pengubah bahasa (**ID / EN**), ikon Notifikasi, ikon Keranjang Belanja (*Cart Badge*), dan profil akun.
   * **Tata Letak Katalog:** *Responsive Grid System* ($2\text{ kolom}$ pada *mobile*, $4\text{ kolom}$ pada *desktop* $1280\text{px} - 1920\text{px}$) dengan panel filter kategori di sisi kiri atau *filter chips* di bagian atas.
2. **Antarmuka *Dashboard Owner/Admin* (Layar *Desktop/Tablet* $13\text{ inci} - 24\text{ inci}$):**
   * **Tata Letak:** *Bento Grid System* ($12\text{ Kolom}$) dengan navigasi bilah samping tetap (*Fixed Left Sidebar* lebar $280\text{px}$) untuk memudahkan pengelolaan operasional toko dalam satu layar terpusat.

---

### 7.3. Spesifikasi Komponen Antarmuka (Screen-by-Screen)

#### BAGIAN A: Antarmuka *Customer* (Pengalaman Belanja & *Commission*)

* **Layar 1: Halaman Beranda & Katalog Produk (*Home & Catalog*)**
  * *Hero Banner* promosi produk terbaru atau pembukaan slot *Custom Commission*.
  * Bilah pencarian *real-time* (didukung **Meilisearch**) dan filter kategori (*Keychain*, *Sticker*, *Photocard Holder*, *Carabiner*, *Pin*, *Pouch*, *Lanyard*, *Tas Laptop*).
  * Kartu Produk (*Product Card*) menampilkan foto produk, label kategori, nama produk, harga dalam Rupiah ($\text{Rp}$), *rating* ulasan, dan tombol cepat **"+ Keranjang"**.
* **Layar 2: Detail Produk & Ulasan (*Product Detail*)**
  * Galeri foto produk, deskripsi spesifikasi ukuran/bahan, sisa stok, pilihan kuantitas, serta daftar ulasan dan penilaian (*Reviews*) dari pembeli sebelumnya.
* **Layar 3: Keranjang Belanja & *Checkout* Terintegrasi**
  * Ringkasan item di keranjang, kolom input kode voucer/diskon (**Promotions**), dan formulir alamat pengiriman domestik.
  * Pilihan kurir dan ongkos kirim otomatis dari API **Biteship** (JNE, J&T, SiCepat, AnterAja, dll.).
  * Tombol **"Bayar Sekarang"** yang memunculkan *Snap Modal / Redirect* **Midtrans** untuk pembayaran QRIS, *Virtual Account*, atau Kartu Debit.
* **Layar 4: Formulir Pengajuan *Commission / Custom Order***
  * Panduan langkah demi langkah (*Wizard Step*) pengajuan pesanan kustom:
    1. Pilih jenis *merchandise* dan masukkan jumlah pesanan.
    2. Isi detail spesifikasi desain dan catatan tambahan.
    3. Area *Drag-and-Drop Upload* gambar referensi (dilengkapi keterangan privasi bahwa gambar referensi hanya ditinjau manual oleh *Owner* dan tidak diproses menggunakan AI).
* **Layar 5: Riwayat Pembelian & Pelacakan Status (*Order & Commission Tracking*)**
  * Menampilkan indikator progres tahapan pesanan (`Menunggu Pembayaran` $\rightarrow$ `Diproses` $\rightarrow$ `Dikirim` $\rightarrow$ `Selesai`) beserta pelacakan posisi paket langsung dari integrasi **Biteship** dan tombol pemberian ulasan saat barang tiba.

#### BAGIAN B: Antarmuka *Dashboard Owner/Admin* (Fokus Kecepatan Operasional)

* **Komponen 1: Panel Navigasi Samping (*Left Sidebar - Lebar $280\text{px}$*)**
  * Menu navigasi ke: *Dashboard Ringkasan*, *Manajemen Produk & Stok*, *Pesanan Masuk* (dengan *badge* jumlah pesanan baru), *Peninjauan Commission*, *Manajemen Promosi*, dan *Laporan Penjualan*.
* **Komponen 2: Kartu Ringkasan Penjualan & Analitik (*Top Bento Panel*)**
  * Kartu metrik utama: Total Pendapatan ($\text{Rp}$), Jumlah Pesanan Aktif, Jumlah Pengajuan *Commission* Baru, dan Peringatan Stok Menipis.
  * Grafik batang/garis tren penjualan bulanan serta daftar **Produk Terlaris (*Best Sellers*)**.
* **Komponen 3: Panel Manajemen Pesanan, Pembayaran & Pengiriman (*Center Split Panel*)**
  * Tabel daftar pesanan dengan filter status pembayaran **Midtrans** (*badge* Hijau/Kuning/Merah) dan status pengiriman **Biteship** (cetak label pengiriman, input/pembaruan resi otomatis).
* **Komponen 4: Panel Peninjauan *Commission / Custom Order* (*Bottom/Dedicated Panel*)**
  * Menampilkan detail pengajuan kustom dari *Customer*, pratinjau gambar referensi, tombol aksi **"Setujui & Tetapkan Harga"** (memunculkan input harga $\text{Rp}$ dan ketentuan pengerjaan) atau **"Tolak / Minta Revisi"**.

---

### 7.4. Spesifikasi Teknis *Frontend* & Pedoman Kemudahan Penggunaan

* **Framework UI & Styling:** Dibangun menggunakan **Vue.js** dan **Tailwind CSS** untuk menjaga konsistensi *spacing*, *border-radius* ($8\text{px} - 12\text{px}$), dan palet warna di seluruh komponen.
* **Dukungan Dwibahasa (*Localization*):** Menyediakan *toggle* bahasa **Indonesia (ID)** dan **Inggris (EN)** pada antarmuka *Customer* (menggunakan `vue-i18n`), dengan ketentuan seluruh harga dan pembayaran tetap menggunakan mata uang Rupiah ($\text{IDR}$) untuk wilayah pengiriman Indonesia.
* **Animasi & Transisi:** Menggunakan transisi CSS `ease-in-out` berdurasi $200\text{ ms} - 300\text{ ms}$ untuk interaksi *hover* kartu produk, pembukaan *drawer* keranjang belanja, dan notifikasi *toast*.
* **Ikonografi & Kontras Visual:** Menggunakan **Lucide Icons** atau **Phosphor Icons** dengan ketebalan garis $2\text{px}$. Setiap status transaksi tidak hanya dibedakan dengan warna, tetapi juga dilengkapi **ikon** dan **label teks** yang jelas.
* **Responsivitas & Area Sentuh:** Seluruh tombol interaktif pada tampilan *mobile* memiliki ukuran area sentuh minimal $44 \times 44\text{ piksel}$ hingga $48 \times 48\text{ piksel}$ agar nyaman digunakan di layar ponsel.

---

## 8. Kebutuhan Fungsional (Functional Requirements)

| ID | Aktor | Modul | Deskripsi Kebutuhan Fungsional | Prioritas |
| :--- | :--- | :--- | :--- | :--- |
| **FR-01** | *Customer* | Katalog & Pencarian | Sistem mampu menampilkan katalog dan detail produk serta menyediakan pencarian cepat dan filter kategori menggunakan Meilisearch. | *Must Have* |
| **FR-02** | *Customer* | Keranjang & *Checkout* | Sistem memungkinkan pelanggan mengelola keranjang belanja, menggunakan kode diskon (*Promotions*), dan melakukan *checkout*. | *Must Have* |
| **FR-03** | *Customer* & *System* | Pembayaran & Pengiriman | Sistem terintegrasi dengan Midtrans untuk memproses pembayaran digital dan Biteship untuk menghitung ongkos kirim serta melacak pengiriman. | *Must Have* |
| **FR-04** | *Customer* | *Commission Order* | Sistem menyediakan formulir pengajuan pesanan kustom beserta fitur unggah gambar referensi dan pemantauan status peninjauan. | *Must Have* |
| **FR-05** | *Customer* | Riwayat, Notifikasi & Ulasan | Sistem menampilkan riwayat pembelian, mengirimkan notifikasi status pesanan, dan menyediakan fitur ulasan serta *rating* produk. | *Should Have* |
| **FR-06** | *Owner/Admin* | Manajemen Produk & Stok | Sistem memungkinkan Admin melakukan autentikasi login dan mengelola data produk, kategori, harga, stok, serta kode promosi. | *Must Have* |
| **FR-07** | *Owner/Admin* | Manajemen Pesanan & *Commission* | Sistem memungkinkan Admin memverifikasi pesanan reguler, memantau pembayaran/pengiriman, serta meninjau dan menetapkan harga pengajuan *Commission*. | *Must Have* |
| **FR-08** | *Owner/Admin* | *Dashboard* Penjualan | Sistem menampilkan ringkasan informasi penjualan, status pesanan, dan daftar produk terlaris pada *Dashboard* Admin. | *Must Have* |

---

## 9. Kebutuhan Non-Fungsional & Keamanan (Non-Functional & Security Requirements)

* **Performa & Optimasi (Performance):**
  * Menggunakan **Redis** untuk *caching* katalog produk, manajemen sesi (*session*), dan antrean (*queue*) pengiriman notifikasi.
  * Target waktu respons (*latency*) *endpoint* API standar di bawah $200\text{ ms}$.
* **Keamanan Aplikasi Web (Security):**
  * Mengacu pada standar **OWASP Top 10** dan **NIST SP 800-115**, mencakup autentikasi pengguna, pembatasan hak akses berbasis peran (*Role-Based Access Control* antara *Customer* dan *Owner/Admin*), validasi seluruh masukan (*input validation* & sanitasi berkas gambar referensi), serta proteksi terhadap *SQL Injection*, *XSS*, dan *CSRF* melalui fitur bawaan **Laravel**.
* **Batasan Penggunaan AI & Perlindungan Karya Orisinal:**
  * Seluruh aset ilustrasi/karya orisinal milik *Owner* Napiripu serta gambar referensi yang diunggah oleh *Customer* pada fitur *Commission* disimpan secara aman di penyimpanan sistem dan **dilarang keras dimasukkan atau diproses ke dalam AI**.
  * Perancangan antarmuka (Figma), diagram teknis (Draw.io), basis data (MySQL), dan kode program dikerjakan secara manual oleh tim pengembang.

---

## 10. Kerangka Evaluasi & Validasi Proyek (Testing & KPIs)

Mengikuti metode *Waterfall Iteratif* dan tahapan *CHECK*, *TEST/INTEGRATE*, *EVALUATE*, serta *IMPROVE* pada Kerangka Kerja Capstone, sistem divalidasi melalui indikator berikut:

1. **Pengujian API & Integrasi (*Postman*):** Seluruh *endpoint* RESTful API Laravel serta komunikasi *webhook* dengan layanan **Midtrans**, **Biteship**, dan **Meilisearch** berjalan akurat dengan waktu respons $< 200\text{ ms}$ untuk operasi standar.
2. **Pengujian Fungsional Otomatis (*Cypress*):** Pengujian *End-to-End Black Box Testing* pada skenario utama *Customer* (pencarian produk, keranjang, *checkout*, pengajuan *commission*) dan *Owner/Admin* (manajemen produk, pesanan, persetujuan *commission*) berjalan dengan tingkat keberhasilan $100\%$ sesuai *test case*.
3. **Evaluasi Kegunaan Pengguna (*System Usability Scale* / SUS):** Pengukuran tingkat kemudahan penggunaan dan kejelasan informasi prototipe oleh *Owner/Admin* dan calon pelanggan mencapai skor rata-rata **SUS $\ge 70$**.