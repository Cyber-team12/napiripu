<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Support\SafeCache;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public const DEFAULT_PRODUCT_STOCK = 25;

    public function run(): void
    {
        $this->seedAdminUser();
        $categoryMap = $this->seedCategories();
        $this->seedProducts($categoryMap);

        SafeCache::forgetStorefrontAndAnalytics();
    }

    /**
     * Ensure default administrator account exists without seeding dummy customers.
     */
    private function seedAdminUser(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@napiripu.com'],
            [
                'name' => 'Admin NAPIRIPU',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
                'locale' => 'id',
                'email_verified_at' => now(),
            ]
        );
    }

    /**
     * Seed product categories idempotently and return slug-to-id mapping.
     *
     * @return array<string, int>
     */
    private function seedCategories(): array
    {
        $categories = [
            ['name' => 'BabyTEEN', 'slug' => 'babyteen', 'description' => 'Koleksi BabyTEEN SEVENTEEN', 'sort_order' => 1],
            ['name' => 'Cahol', 'slug' => 'cahol', 'description' => 'Koleksi Cahol SEVENTEEN', 'sort_order' => 2],
            ['name' => 'Chill Chill!', 'slug' => 'chill-chill', 'description' => 'Koleksi Chill Chill! SEVENTEEN', 'sort_order' => 3],
            ['name' => 'Going SVT Animal', 'slug' => 'going-svt-animal', 'description' => 'Koleksi Going SVT Animal', 'sort_order' => 4],
            ['name' => 'SVT Wizard', 'slug' => 'svt-wizard', 'description' => 'Koleksi SVT Wizard', 'sort_order' => 5],
            ['name' => 'Wonwoo Edition', 'slug' => 'wonwoo-edition', 'description' => 'Koleksi spesial Wonwoo', 'sort_order' => 6],
        ];

        $categoryMap = [];

        foreach ($categories as $cat) {
            $category = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'sort_order' => $cat['sort_order'],
                    'is_active' => true,
                ]
            );

            $categoryMap[$cat['slug']] = $category->id;
        }

        return $categoryMap;
    }

    /**
     * Seed clean product catalog with deterministic stock and zero dummy sales/review telemetry.
     *
     * @param  array<string, int>  $categoryMap
     */
    private function seedProducts(array $categoryMap): void
    {
        foreach ($this->catalogProducts() as $i => $p) {
            $hasDiscount = !empty($p['sale']);
            $sku = 'NP-' . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT);
            $isFlashSale = in_array($p['badge'], ['SALE', 'HOT'], true);

            Product::updateOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $categoryMap[$p['cat']],
                    'name' => $p['name'],
                    'slug' => Str::slug($p['name']) . '-' . ($i + 1),
                    'description' => $p['desc'],
                    'price' => $hasDiscount ? $p['sale'] : $p['price'],
                    'sale_price' => $hasDiscount ? $p['price'] : null,
                    'stock' => self::DEFAULT_PRODUCT_STOCK,
                    'status' => 'active',
                    'images' => [$p['img']],
                    'is_featured' => in_array($p['badge'], ['LIMITED', 'HOT', 'NEW'], true),
                    'is_flash_sale' => $isFlashSale,
                    'flash_sale_ends_at' => $isFlashSale ? now()->addDays(14) : null,
                    'weight' => $p['weight'],
                    'sold_count' => 0,
                    'view_count' => 0,
                    'rating_avg' => 0,
                    'rating_count' => 0,
                ]
            );
        }
    }

    /**
     * Base 37 product catalog entries without dummy ratings, reviews, or transaction records.
     *
     * @return array<int, array<string, mixed>>
     */
    private function catalogProducts(): array
    {
        return [
            // ── BabyTEEN (6 produk) ──
            [
                'cat' => 'babyteen',
                'name' => 'Keychain Acrylic BabyTEEN Set',
                'price' => 56500,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztf-mtknc51xpp1g23@resize_w900_nl.webp',
                'badge' => 'SALE',
                'weight' => 100,
                'desc' => 'Gantungan kunci akrilik karakter BabyTEEN dengan hasil cetak dua sisi yang jernih. Ringan dan pas buat digantung di tas sekolah, pouch, atau gantungan kunci kamar.',
            ],
            [
                'cat' => 'babyteen',
                'name' => 'Bundle Set Merchandise BabyTEEN',
                'price' => 178000,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztg-mtknc5d0vg96b6.webp',
                'badge' => 'NEW',
                'weight' => 380,
                'desc' => 'Paket hemat koleksi BabyTEEN dalam satu set siap pajang. Cocok kalau kamu mau punya beberapa item sekaligus atau dijadikan kado buat teman sesama Carat.',
            ],
            [
                'cat' => 'babyteen',
                'name' => 'Keychain Acrylic BabyTEEN SVT',
                'price' => 59500,
                'sale' => 74375,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztj-mtknc4zvi0w7e7@resize_w900_nl.webp',
                'badge' => 'HOT',
                'weight' => 100,
                'desc' => 'Gantungan kunci akrilik seri BabyTEEN bergaya chibi dengan potongan pinggir yang halus. Kait besinya kuat jadi aman dipakai harian di totebag atau ransel.',
            ],
            [
                'cat' => 'babyteen',
                'name' => 'Keychain Acrylic BabyTEEN Set (Sealed)',
                'price' => 61000,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81zto-mtknc524w747b3@resize_w900_nl.webp',
                'badge' => '',
                'weight' => 100,
                'desc' => 'Keychain akrilik BabyTEEN kondisi masih tersegel rapi dengan plastik pelindung di permukaannya. Tinggal kelupas lapisannya sebelum dipasang supaya warnanya makin mengkilap.',
            ],
            [
                'cat' => 'babyteen',
                'name' => 'Keychain Acrylic SVT BabyTEEN Set',
                'price' => 62500,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134207-81ztk-mtklk86lu4n9e2.webp',
                'badge' => 'SALE',
                'weight' => 100,
                'desc' => 'Set gantungan kunci akrilik BabyTEEN dengan palet warna pastel yang lembut. Ukurannya ringkas di tangan dan nggak bikin resleting tas terasa berat.',
            ],
            [
                'cat' => 'babyteen',
                'name' => 'BabyTEEN Starter Pack Bundle',
                'price' => 155000,
                'sale' => 205000,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81zto-mtknc524w747b3@resize_w900_nl.webp',
                'badge' => 'LIMITED',
                'weight' => 380,
                'desc' => 'Paket awal koleksi BabyTEEN berisi pernak-pernik pilihan dengan harga lebih miring daripada beli satuan. Enak buat melengkapi sudut koleksi di meja belajar.',
            ],

            // ── Cahol (7 produk) ──
            [
                'cat' => 'cahol',
                'name' => 'Photocard Holder SVT Carat\'s Home & Headliner',
                'price' => 111000,
                'sale' => 138750,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Cahol Carat_s Home & Headliner/id-11134207-7rbk0-maibwwfi8l88eb@resize_w900_nl.webp',
                'badge' => 'LIMITED',
                'weight' => 180,
                'desc' => 'Tempat photocard akrilik bening tema Carat\'s Home & Headliner. Menjaga photocard kesayanganmu tetap lurus, bebas debu, dan aman dibawa jalan atau nonton konser.',
            ],
            [
                'cat' => 'cahol',
                'name' => 'Clear Photocard Holder Carat\'s Home & Headliner',
                'price' => 112500,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Cahol Carat_s Home & Headliner/id-11134207-7rbk3-maibwwf8adt795@resize_w900_nl.webp',
                'badge' => 'SALE',
                'weight' => 180,
                'desc' => 'Card holder transparan dengan frame ilustratif tipis jadi wajah bias di photocard tetap terlihat utuh tanpa ketutup dekorasi ramai. Sudah termasuk pengait ke tas.',
            ],
            [
                'cat' => 'cahol',
                'name' => 'Photocard Holder BabyTEEN Pastel',
                'price' => 114000,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/SEVENTEEN Cahol/id-11134207-7rasd-m0t0ubp0nlsw25@resize_w900_nl.webp',
                'badge' => 'NEW',
                'weight' => 180,
                'desc' => 'Holder photocard bernuansa pastel manis dengan ilustrasi BabyTEEN di sekeliling bingkai. Muat untuk ukuran PC album standar maupun ID card tipis plus inner sleeve.',
            ],
            [
                'cat' => 'cahol',
                'name' => 'Photocard Holder SEVENTEEN Pastel',
                'price' => 115500,
                'sale' => 144375,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/SEVENTEEN Cahol/id-11134207-7rasg-m0g1jq50spc79e@resize_w900_nl.webp',
                'badge' => 'HOT',
                'weight' => 180,
                'desc' => 'Case pelindung photocard warna pastel yang manis digantung di tas hangout atau dipajang di rak. Bahan akriliknya tebal jadi lebih aman saat tas penuh.',
            ],
            [
                'cat' => 'cahol',
                'name' => 'Photocard Holder Wonwoo Cam3bo1',
                'price' => 117000,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Wonwoo Gameboy/id-11134207-7r98z-lprdvicz0lqe8b@resize_w900_nl.webp',
                'badge' => '',
                'weight' => 180,
                'desc' => 'Tempat photocard edisi Wonwoo Cam3bo1 bergaya konsol retro nuansa biru-ungu kalem. Bikin photocard Wonwoo di tasmu makin mencuri perhatian pas meetup atau ke kafe.',
            ],
            [
                'cat' => 'cahol',
                'name' => 'ID Holder Acrylic Wonwoo Game Boy',
                'price' => 110500,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Wonwoo Gameboy/id-11134207-7r992-lprdvicyz75y22@resize_w900_nl.webp',
                'badge' => 'SALE',
                'weight' => 180,
                'desc' => 'Tempat ID card dan photocard bahan akrilik bertema Game Boy edisi Wonwoo. Nyaman dipasang ke lanyard buat kartu akses kampus, kantor, atau acara nobar.',
            ],
            [
                'cat' => 'cahol',
                'name' => 'Photocard Holder Wonwoo CAM3 BO1',
                'price' => 112000,
                'sale' => 140000,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Wonwoo Gameboy/id-11134207-7r992-lx8jl6tp4c2m8c@resize_w900_nl.webp',
                'badge' => 'LIMITED',
                'weight' => 180,
                'desc' => 'Versi Wonwoo CAM3 BO1 dengan detail cetak dua sisi dan slot kartu yang pas tanpa membuat pinggiran photocard lecet saat keluar-masuk.',
            ],

            // ── Chill Chill! (4 produk) ──
            [
                'cat' => 'chill-chill',
                'name' => 'Bundle Carabiner & Photocard Set',
                'price' => 178500,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Carabinder/carabinder_produk.webp',
                'badge' => 'SALE',
                'weight' => 380,
                'desc' => 'Paket gabungan carabiner karakter Chill Chill! dan set photocard pilihan. Lebih hemat dan langsung siap dikaitkan ke tas atau ikat pinggang buat gaya kasual.',
            ],
            [
                'cat' => 'chill-chill',
                'name' => 'Carabiner Keychain SVT Animal Catalog',
                'price' => 75000,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Carabinder/carabinder_catalog.webp',
                'badge' => 'NEW',
                'weight' => 130,
                'desc' => 'Gantungan carabiner ilustratif karakter hewan dari seri Chill Chill!. Kait pegasnya kokoh untuk menampung kunci kamar, case TWS, atau gantungan tambahan lainnya.',
            ],
            [
                'cat' => 'chill-chill',
                'name' => 'Keychain Acrylic Kucing Lucu Set',
                'price' => 61500,
                'sale' => 76875,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Keychain/keychain_produk.webp',
                'badge' => 'HOT',
                'weight' => 100,
                'desc' => 'Keychain akrilik karakter kucing santai dengan ekspresi kocak dan warna cerah. Cetakannya tahan cipratan air ringan dan gampang dibersihkan.',
            ],
            [
                'cat' => 'chill-chill',
                'name' => 'Keychain Acrylic SVT BabyTEEN Catalog',
                'price' => 55000,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Keychain/keychain_catalog.webp',
                'badge' => '',
                'weight' => 100,
                'desc' => 'Pilihan keychain akrilik seri Chill Chill! versi BabyTEEN dengan beragam pose santai. Simpel dipakai harian maupun ditata di rak koleksi.',
            ],

            // ── Going SVT Animal (4 produk) ──
            [
                'cat' => 'going-svt-animal',
                'name' => 'Sticker Pack Going Seventeen Animal',
                'price' => 46500,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224o-mhovryctsdfobc@resize_w900_nl.webp',
                'badge' => 'SALE',
                'weight' => 90,
                'desc' => 'Satu pack stiker die-cut karakter hewan ala Going Seventeen yang sudah terpotong mengikuti bentuk. Pas buat ditempel di casing HP, laptop, tumbler, atau jurnal.',
            ],
            [
                'cat' => 'going-svt-animal',
                'name' => 'Keychain Acrylic Going Seventeen Animal',
                'price' => 58000,
                'sale' => 72500,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224r-mhovrycqidqafc@resize_w900_nl.webp',
                'badge' => 'LIMITED',
                'weight' => 100,
                'desc' => 'Gantungan kunci akrilik edisi karakter hewan dari keseruan episode Going Seventeen. Bentuknya yang unik langsung bikin tas atau dompetmu punya ciri khas.',
            ],
            [
                'cat' => 'going-svt-animal',
                'name' => 'Sticker Sheet SVT Animal Character',
                'price' => 49500,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224r-mhovryctqyv845@resize_w900_nl.webp',
                'badge' => 'SALE',
                'weight' => 90,
                'desc' => 'Lembaran stiker kiss-cut karakter hewan versi chibi, tinggal kupas dan tempel tanpa perlu gunting. Cocok untuk menghias toploader photocard atau planner harian.',
            ],
            [
                'cat' => 'going-svt-animal',
                'name' => 'Sticker Sheet SVT Going Animal',
                'price' => 51000,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224s-mhovrycn2rrcd7@resize_w900_nl.webp',
                'badge' => 'NEW',
                'weight' => 90,
                'desc' => 'Lembar stiker Going Animal berisi aneka ekspresi menggemaskan dalam satu halaman. Lemnya merekat rapi di permukaan halus dan tidak gampang sobek.',
            ],

            // ── SVT Wizard (6 produk) ──
            [
                'cat' => 'svt-wizard',
                'name' => 'Bundle Keychain & Sticker SVT Wizard',
                'price' => 182500,
                'sale' => 228125,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0g-mdela9ib4ya446.webp',
                'badge' => 'HOT',
                'weight' => 380,
                'desc' => 'Paket hemat berisi gantungan kunci dan stiker bertema penyihir SVT Wizard. Pas banget buat kolektor tema fantasi karena jatuhnya lebih murah daripada beli terpisah.',
            ],
            [
                'cat' => 'svt-wizard',
                'name' => 'Standee Acrylic SVT Wizard Hogwarts',
                'price' => 126000,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0i-mdela9ib4yduc4.webp',
                'badge' => '',
                'weight' => 200,
                'desc' => 'Pajangan meja akrilik bergaya murid sekolah sihir lengkap dengan dudukan yang kokoh agar berdiri seimbang. Manis dipajang di meja kerja atau samping monitor.',
            ],
            [
                'cat' => 'svt-wizard',
                'name' => 'Keychain Acrylic SVT Wizard Hogwarts',
                'price' => 57500,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0k-mdela9ibakjw99.webp',
                'badge' => 'SALE',
                'weight' => 100,
                'desc' => 'Gantungan kunci akrilik karakter dengan jubah penyihir berwarna hangat dan detail garis yang rapi. Ringan digantung di resleting tas ransel maupun sling bag.',
            ],
            [
                'cat' => 'svt-wizard',
                'name' => 'Sticker Sheet SEVENTEEN The Wizard',
                'price' => 49000,
                'sale' => 61250,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0o-mdela9ibbz4c97.webp',
                'badge' => 'LIMITED',
                'weight' => 90,
                'desc' => 'Lembaran stiker bertema dunia sihir dengan berbagai ilustrasi kecil siap tempel untuk dekorasi toploader photocard, sampul binder, atau catatan kuliah.',
            ],
            [
                'cat' => 'svt-wizard',
                'name' => 'Bundle Set SVT The Wizard',
                'price' => 180500,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0r-mdela9ib6cuk94.webp',
                'badge' => 'SALE',
                'weight' => 380,
                'desc' => 'Paket koleksi seri SVT The Wizard lengkap dalam satu checkout. Dikemas berlapis kardus dan bubble wrap supaya aman selama perjalanan.',
            ],
            [
                'cat' => 'svt-wizard',
                'name' => 'Sticker Sheet SVT Wizard Catalog',
                'price' => 52000,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0u-mdela9iv45h0ec.webp',
                'badge' => 'NEW',
                'weight' => 90,
                'desc' => 'Varian katalog stiker edisi SVT Wizard berisi karakter chibi dan ikon properti sihir mungil. Mudah dikelupas dan menempel rata di permukaan plastik maupun kertas.',
            ],

            // ── Wonwoo Edition (10 produk) ──
            [
                'cat' => 'wonwoo-edition',
                'name' => 'Keychain Acrylic Wonwoo BabyTEEN',
                'price' => 55500,
                'sale' => 69375,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-7ra0j-mc0hrh5mtq6j3b@resize_w900_nl.webp',
                'badge' => 'HOT',
                'weight' => 100,
                'desc' => 'Gantungan kunci akrilik karakter Wonwoo versi BabyTEEN berkacamata yang khas. Pas untuk menemani kegiatan sehari-hari atau melengkapi pajangan meja.',
            ],
            [
                'cat' => 'wonwoo-edition',
                'name' => 'Non-Package Bundle Wonwoo Birthday',
                'price' => 177000,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztg-mfc49bp9soi171@resize_w900_nl.webp',
                'badge' => '',
                'weight' => 380,
                'desc' => 'Set edisi ulang tahun Wonwoo tanpa boks kemasan luar sehingga harganya lebih hemat, sementara seluruh isi item koleksi tetap lengkap dan dipacking aman.',
            ],
            [
                'cat' => 'wonwoo-edition',
                'name' => 'Standee Acrylic Karakter Kucing',
                'price' => 128500,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81zth-mfc49bon1rf1b4@resize_w900_nl.webp',
                'badge' => 'SALE',
                'weight' => 200,
                'desc' => 'Mini standee akrilik bertema karakter Wonwoo dan kucing menggemaskan dengan kaki penyangga presisi. Awet dan manis dipajang di rak buku atau meja belajar.',
            ],
            [
                'cat' => 'wonwoo-edition',
                'name' => 'Keychain Acrylic Wonwoo Non-Package',
                'price' => 60000,
                'sale' => 75000,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztj-mfc49bomyya556.webp',
                'badge' => 'LIMITED',
                'weight' => 100,
                'desc' => 'Gantungan kunci edisi ulang tahun Wonwoo versi satuan tanpa boks paket. Permukaannya tetap dilindungi lapisan film tipis supaya terhindar dari goresan.',
            ],
            [
                'cat' => 'wonwoo-edition',
                'name' => 'Bundle Merchandise Ulang Tahun Wonwoo',
                'price' => 181500,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81zto-mfc49bon0cul75.webp',
                'badge' => 'SALE',
                'weight' => 380,
                'desc' => 'Paket spesial ulang tahun Wonwoo berisi beberapa item bertema senada dalam satu kemasan rapi. Cocok dikoleksi sendiri maupun hadiah buat teman.',
            ],
            [
                'cat' => 'wonwoo-edition',
                'name' => 'Wonwoo Birthday Sticker Sheet',
                'price' => 45000,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztq-mfc49bon35zha6.webp',
                'badge' => 'NEW',
                'weight' => 90,
                'desc' => 'Lembar stiker edisi ulang tahun Wonwoo bernuansa biru lembut dengan ilustrasi kue dan aksesori manis. Seru buat hiasan album, casing HP, dan jurnal.',
            ],
            [
                'cat' => 'wonwoo-edition',
                'name' => 'Keychain Karakter Kartun Wonwoo',
                'price' => 56500,
                'sale' => 70625,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wj-mpa9euxgvjf04d@resize_w900_nl.webp',
                'badge' => 'HOT',
                'weight' => 100,
                'desc' => 'Gantungan kunci tema Wonwoo Gamer Cat yang menggambarkan karakter kucing imut lagi asyik nge-game. Ukurannya pas digantung di tas selempang atau kunci motor.',
            ],
            [
                'cat' => 'wonwoo-edition',
                'name' => 'Bundle Pouch Keychain Sticker Wonwoo',
                'price' => 178000,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wm-mpa9euxd8wlre9@resize_w900_nl.webp',
                'badge' => '',
                'weight' => 380,
                'desc' => 'Paket lengkap berisi pouch serbaguna, keychain akrilik, dan stiker edisi Wonwoo Gamer Cat. Praktis dipakai buat menyimpan earphone, lip balm, atau uang koin.',
            ],
            [
                'cat' => 'wonwoo-edition',
                'name' => 'Bundle Pin Pouch Card Chibi Wonwoo',
                'price' => 179500,
                'sale' => null,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wq-mpa9euxa1q17dc@resize_w900_nl.webp',
                'badge' => 'SALE',
                'weight' => 380,
                'desc' => 'Set isi pin, pouch, dan kartu ilustrasi chibi Wonwoo dengan desain senada. Langsung siap dipakai sekaligus biar tampil matching saat hangout atau event fandom.',
            ],
            [
                'cat' => 'wonwoo-edition',
                'name' => 'Pouch Karakter Wonwoo SEVENTEEN',
                'price' => 61000,
                'sale' => 76250,
                'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wt-mpa9euxgu4uk59@resize_w900_nl.webp',
                'badge' => 'LIMITED',
                'weight' => 100,
                'desc' => 'Pouch ringkas bergambar chibi Wonwoo Gamer Cat untuk menyimpan kabel charger, koin, atau alat tulis kecil. Jahitan pinggirnya rapi dengan resleting yang lancar ditarik.',
            ],
        ];
    }
}
