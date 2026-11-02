NAPIRIPU. Admin Panel — versi desain dirapikan & disinkronkan dengan tampilan customer

Struktur:
- index.html      : struktur halaman
- css/style.css   : seluruh CSS dan penyesuaian tampilan
- js/script.js    : data + JavaScript dashboard (36 produk asli SEVENTEEN)

Cara menjalankan:
1. Ekstrak folder ini ke htdocs, misalnya D:\xampp\htdocs\napiripu-admin
   - Atau taruh di dalam folder customer (napiripu/) agar gambar produk
     otomatis ikut (folder images/).
2. Buka browser: http://localhost/napiripu/admin/  (atau path sesuai struktur)
3. Login demo:
   Email    : admin@napiripu.kr
   Password : admin123

Catatan:
- Tailwind CDN, Lucide icons, Google Fonts, dan gambar dari URL eksternal
  memerlukan koneksi internet.
- Data produk, kategori, harga disinkronkan dengan tampilan customer
  (BabyTEEN, Cahol, Chill Chill!, Going SVT Animal, SVT Wizard, Wonwoo Edition).
- Tema warna mengikuti customer: navy gelap + aksen gradien pink (#FF85A1)
  dan biru (#89CFF0) yang membentuk nuansa "ungu hint putih".
- Data/login masih simulasi di browser, belum terhubung database/backend.
- Jika ingin gambar produk tampil penuh di tabel/modal, taruh folder ini
  di dalam folder customer yang punya /images, atau copy folder images/.
