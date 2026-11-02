<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Shipment;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== ADMIN USER =====
        User::create([
            'name' => 'Admin NAPIRIPU',
            'email' => 'admin@napiripu.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'locale' => 'id',
            'email_verified_at' => now(),
        ]);

        // ===== DEMO CUSTOMERS =====
        $customers = [
            ['name' => 'Ayu Lestari', 'email' => 'ayu@email.com', 'phone' => '081234567001', 'city' => 'Jakarta', 'province' => 'DKI Jakarta'],
            ['name' => 'Budi Santoso', 'email' => 'budi@email.com', 'phone' => '081234567002', 'city' => 'Bandung', 'province' => 'Jawa Barat'],
            ['name' => 'Citra Dewi', 'email' => 'citra@email.com', 'phone' => '081234567003', 'city' => 'Surabaya', 'province' => 'Jawa Timur'],
            ['name' => 'Dinda Putri', 'email' => 'dinda@email.com', 'phone' => '081234567004', 'city' => 'Yogyakarta', 'province' => 'DI Yogyakarta'],
            ['name' => 'Eka Ramadhani', 'email' => 'eka@email.com', 'phone' => '081234567005', 'city' => 'Semarang', 'province' => 'Jawa Tengah'],
        ];

        foreach ($customers as $c) {
            User::create([
                ...$c,
                'password' => Hash::make('password'),
                'role' => 'customer',
                'locale' => 'id',
                'email_verified_at' => now(),
            ]);
        }

        // ===== CATEGORIES (from template - matching exactly) =====
        $categories = [
            ['name' => 'BabyTEEN', 'slug' => 'babyteen', 'description' => 'Koleksi BabyTEEN SEVENTEEN', 'sort_order' => 1],
            ['name' => 'Cahol', 'slug' => 'cahol', 'description' => 'Koleksi Cahol SEVENTEEN', 'sort_order' => 2],
            ['name' => 'Chill Chill!', 'slug' => 'chill-chill', 'description' => 'Koleksi Chill Chill! SEVENTEEN', 'sort_order' => 3],
            ['name' => 'Going SVT Animal', 'slug' => 'going-svt-animal', 'description' => 'Koleksi Going SVT Animal', 'sort_order' => 4],
            ['name' => 'SVT Wizard', 'slug' => 'svt-wizard', 'description' => 'Koleksi SVT Wizard', 'sort_order' => 5],
            ['name' => 'Wonwoo Edition', 'slug' => 'wonwoo-edition', 'description' => 'Koleksi spesial Wonwoo', 'sort_order' => 6],
        ];

        foreach ($categories as $cat) {
            Category::create([...$cat, 'is_active' => true]);
        }

        // ===== 36 PRODUCTS (matching template data EXACTLY) =====
        $products = [
            // ── BabyTEEN (6 produk) ──
            ['cat' => 'babyteen', 'name' => 'Keychain Acrylic BabyTEEN Set', 'price' => 56500, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztf-mtknc51xpp1g23@resize_w900_nl.webp', 'badge' => 'SALE', 'rating' => 4.9, 'reviews' => 81, 'weight' => 100],
            ['cat' => 'babyteen', 'name' => 'Bundle Set Merchandise BabyTEEN', 'price' => 178000, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztg-mtknc5d0vg96b6.webp', 'badge' => 'NEW', 'rating' => 4.7, 'reviews' => 112, 'weight' => 380],
            ['cat' => 'babyteen', 'name' => 'Keychain Acrylic BabyTEEN SVT', 'price' => 59500, 'sale' => 74375, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztj-mtknc4zvi0w7e7@resize_w900_nl.webp', 'badge' => 'HOT', 'rating' => 4.8, 'reviews' => 143, 'weight' => 100],
            ['cat' => 'babyteen', 'name' => 'Keychain Acrylic BabyTEEN Set (Sealed)', 'price' => 61000, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81zto-mtknc524w747b3@resize_w900_nl.webp', 'badge' => '', 'rating' => 5.0, 'reviews' => 174, 'weight' => 100],
            ['cat' => 'babyteen', 'name' => 'Keychain Acrylic SVT BabyTEEN Set', 'price' => 62500, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134207-81ztk-mtklk86lu4n9e2.webp', 'badge' => 'SALE', 'rating' => 4.6, 'reviews' => 205, 'weight' => 100],
            ['cat' => 'babyteen', 'name' => 'BabyTEEN Starter Pack Bundle', 'price' => 155000, 'sale' => 205000, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81zto-mtknc524w747b3@resize_w900_nl.webp', 'badge' => 'LIMITED', 'rating' => 4.8, 'reviews' => 95, 'weight' => 380],

            // ── Cahol (7 produk) ──
            ['cat' => 'cahol', 'name' => 'Photocard Holder SVT Carat\'s Home & Headliner', 'price' => 111000, 'sale' => 138750, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Cahol Carat_s Home & Headliner/id-11134207-7rbk0-maibwwfi8l88eb@resize_w900_nl.webp', 'badge' => 'LIMITED', 'rating' => 4.9, 'reviews' => 236, 'weight' => 180],
            ['cat' => 'cahol', 'name' => 'Clear Photocard Holder Carat\'s Home & Headliner', 'price' => 112500, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Cahol Carat_s Home & Headliner/id-11134207-7rbk3-maibwwf8adt795@resize_w900_nl.webp', 'badge' => 'SALE', 'rating' => 4.9, 'reviews' => 267, 'weight' => 180],
            ['cat' => 'cahol', 'name' => 'Photocard Holder BabyTEEN Pastel', 'price' => 114000, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/SEVENTEEN Cahol/id-11134207-7rasd-m0t0ubp0nlsw25@resize_w900_nl.webp', 'badge' => 'NEW', 'rating' => 4.7, 'reviews' => 298, 'weight' => 180],
            ['cat' => 'cahol', 'name' => 'Photocard Holder SEVENTEEN Pastel', 'price' => 115500, 'sale' => 144375, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/SEVENTEEN Cahol/id-11134207-7rasg-m0g1jq50spc79e@resize_w900_nl.webp', 'badge' => 'HOT', 'rating' => 4.8, 'reviews' => 329, 'weight' => 180],
            ['cat' => 'cahol', 'name' => 'Photocard Holder Wonwoo Cam3bo1', 'price' => 117000, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Wonwoo Gameboy/id-11134207-7r98z-lprdvicz0lqe8b@resize_w900_nl.webp', 'badge' => '', 'rating' => 5.0, 'reviews' => 360, 'weight' => 180],
            ['cat' => 'cahol', 'name' => 'ID Holder Acrylic Wonwoo Game Boy', 'price' => 110500, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Wonwoo Gameboy/id-11134207-7r992-lprdvicyz75y22@resize_w900_nl.webp', 'badge' => 'SALE', 'rating' => 4.6, 'reviews' => 391, 'weight' => 180],
            ['cat' => 'cahol', 'name' => 'Photocard Holder Wonwoo CAM3 BO1', 'price' => 112000, 'sale' => 140000, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Wonwoo Gameboy/id-11134207-7r992-lx8jl6tp4c2m8c@resize_w900_nl.webp', 'badge' => 'LIMITED', 'rating' => 4.9, 'reviews' => 422, 'weight' => 180],

            // ── Chill Chill! (4 produk) ──
            ['cat' => 'chill-chill', 'name' => 'Bundle Carabiner & Photocard Set', 'price' => 178500, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Carabinder/carabinder_produk.webp', 'badge' => 'SALE', 'rating' => 4.9, 'reviews' => 53, 'weight' => 380],
            ['cat' => 'chill-chill', 'name' => 'Carabiner Keychain SVT Animal Catalog', 'price' => 75000, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Carabinder/carabinder_catalog.webp', 'badge' => 'NEW', 'rating' => 4.7, 'reviews' => 84, 'weight' => 130],
            ['cat' => 'chill-chill', 'name' => 'Keychain Acrylic Kucing Lucu Set', 'price' => 61500, 'sale' => 76875, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Keychain/keychain_produk.webp', 'badge' => 'HOT', 'rating' => 4.8, 'reviews' => 115, 'weight' => 100],
            ['cat' => 'chill-chill', 'name' => 'Keychain Acrylic SVT BabyTEEN Catalog', 'price' => 55000, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Keychain/keychain_catalog.webp', 'badge' => '', 'rating' => 5.0, 'reviews' => 146, 'weight' => 100],

            // ── Going SVT Animal (4 produk) ──
            ['cat' => 'going-svt-animal', 'name' => 'Sticker Pack Going Seventeen Animal', 'price' => 46500, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224o-mhovryctsdfobc@resize_w900_nl.webp', 'badge' => 'SALE', 'rating' => 4.6, 'reviews' => 177, 'weight' => 90],
            ['cat' => 'going-svt-animal', 'name' => 'Keychain Acrylic Going Seventeen Animal', 'price' => 58000, 'sale' => 72500, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224r-mhovrycqidqafc@resize_w900_nl.webp', 'badge' => 'LIMITED', 'rating' => 4.9, 'reviews' => 208, 'weight' => 100],
            ['cat' => 'going-svt-animal', 'name' => 'Sticker Sheet SVT Animal Character', 'price' => 49500, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224r-mhovryctqyv845@resize_w900_nl.webp', 'badge' => 'SALE', 'rating' => 4.9, 'reviews' => 239, 'weight' => 90],
            ['cat' => 'going-svt-animal', 'name' => 'Sticker Sheet SVT Going Animal', 'price' => 51000, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224s-mhovrycn2rrcd7@resize_w900_nl.webp', 'badge' => 'NEW', 'rating' => 4.7, 'reviews' => 270, 'weight' => 90],

            // ── SVT Wizard (6 produk) ──
            ['cat' => 'svt-wizard', 'name' => 'Bundle Keychain & Sticker SVT Wizard', 'price' => 182500, 'sale' => 228125, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0g-mdela9ib4ya446.webp', 'badge' => 'HOT', 'rating' => 4.8, 'reviews' => 301, 'weight' => 380],
            ['cat' => 'svt-wizard', 'name' => 'Standee Acrylic SVT Wizard Hogwarts', 'price' => 126000, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0i-mdela9ib4yduc4.webp', 'badge' => '', 'rating' => 5.0, 'reviews' => 332, 'weight' => 200],
            ['cat' => 'svt-wizard', 'name' => 'Keychain Acrylic SVT Wizard Hogwarts', 'price' => 57500, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0k-mdela9ibakjw99.webp', 'badge' => 'SALE', 'rating' => 4.6, 'reviews' => 363, 'weight' => 100],
            ['cat' => 'svt-wizard', 'name' => 'Sticker Sheet SEVENTEEN The Wizard', 'price' => 49000, 'sale' => 61250, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0o-mdela9ibbz4c97.webp', 'badge' => 'LIMITED', 'rating' => 4.9, 'reviews' => 394, 'weight' => 90],
            ['cat' => 'svt-wizard', 'name' => 'Bundle Set SVT The Wizard', 'price' => 180500, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0r-mdela9ib6cuk94.webp', 'badge' => 'SALE', 'rating' => 4.9, 'reviews' => 425, 'weight' => 380],
            ['cat' => 'svt-wizard', 'name' => 'Sticker Sheet SVT Wizard Catalog', 'price' => 52000, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0u-mdela9iv45h0ec.webp', 'badge' => 'NEW', 'rating' => 4.7, 'reviews' => 56, 'weight' => 90],

            // ── Wonwoo Edition (10 produk) ──
            ['cat' => 'wonwoo-edition', 'name' => 'Keychain Acrylic Wonwoo BabyTEEN', 'price' => 55500, 'sale' => 69375, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-7ra0j-mc0hrh5mtq6j3b@resize_w900_nl.webp', 'badge' => 'HOT', 'rating' => 4.8, 'reviews' => 87, 'weight' => 100],
            ['cat' => 'wonwoo-edition', 'name' => 'Non-Package Bundle Wonwoo Birthday', 'price' => 177000, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztg-mfc49bp9soi171@resize_w900_nl.webp', 'badge' => '', 'rating' => 5.0, 'reviews' => 118, 'weight' => 380],
            ['cat' => 'wonwoo-edition', 'name' => 'Standee Acrylic Karakter Kucing', 'price' => 128500, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81zth-mfc49bon1rf1b4@resize_w900_nl.webp', 'badge' => 'SALE', 'rating' => 4.6, 'reviews' => 149, 'weight' => 200],
            ['cat' => 'wonwoo-edition', 'name' => 'Keychain Acrylic Wonwoo Non-Package', 'price' => 60000, 'sale' => 75000, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztj-mfc49bomyya556.webp', 'badge' => 'LIMITED', 'rating' => 4.9, 'reviews' => 180, 'weight' => 100],
            ['cat' => 'wonwoo-edition', 'name' => 'Bundle Merchandise Ulang Tahun Wonwoo', 'price' => 181500, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81zto-mfc49bon0cul75.webp', 'badge' => 'SALE', 'rating' => 4.9, 'reviews' => 211, 'weight' => 380],
            ['cat' => 'wonwoo-edition', 'name' => 'Wonwoo Birthday Sticker Sheet', 'price' => 45000, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztq-mfc49bon35zha6.webp', 'badge' => 'NEW', 'rating' => 4.7, 'reviews' => 242, 'weight' => 90],
            ['cat' => 'wonwoo-edition', 'name' => 'Keychain Karakter Kartun Wonwoo', 'price' => 56500, 'sale' => 70625, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wj-mpa9euxgvjf04d@resize_w900_nl.webp', 'badge' => 'HOT', 'rating' => 4.8, 'reviews' => 273, 'weight' => 100],
            ['cat' => 'wonwoo-edition', 'name' => 'Bundle Pouch Keychain Sticker Wonwoo', 'price' => 178000, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wm-mpa9euxd8wlre9@resize_w900_nl.webp', 'badge' => '', 'rating' => 5.0, 'reviews' => 304, 'weight' => 380],
            ['cat' => 'wonwoo-edition', 'name' => 'Bundle Pin Pouch Card Chibi Wonwoo', 'price' => 179500, 'sale' => null, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wq-mpa9euxa1q17dc@resize_w900_nl.webp', 'badge' => 'SALE', 'rating' => 4.6, 'reviews' => 335, 'weight' => 380],
            ['cat' => 'wonwoo-edition', 'name' => 'Pouch Karakter Wonwoo SEVENTEEN', 'price' => 61000, 'sale' => 76250, 'img' => 'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wt-mpa9euxgu4uk59@resize_w900_nl.webp', 'badge' => 'LIMITED', 'rating' => 4.9, 'reviews' => 366, 'weight' => 100],
        ];

        $categoryMap = Category::pluck('id', 'slug')->toArray();

        foreach ($products as $i => $p) {
            // sale_price = origPrice in template (the original higher price)
            // In DB: price = actual selling price, sale_price = discounted price (lower) or null
            // Template: price = selling price, origPrice = original price (higher, strikethrough)
            // So: DB price = template origPrice (or template price if no origPrice), sale_price = template price (if discounted)
            $hasDiscount = !empty($p['sale']);
            Product::create([
                'category_id' => $categoryMap[$p['cat']],
                'name' => $p['name'],
                'slug' => Str::slug($p['name']) . '-' . ($i + 1),
                'description' => 'Merchandise SEVENTEEN fanmade berkualitas tinggi. ' . $p['name'] . ' — Dibuat dengan cinta untuk para CARAT! ✨ Group: SEVENTEEN',
                'price' => $hasDiscount ? $p['sale'] : $p['price'], // original/normal price
                'sale_price' => $hasDiscount ? $p['price'] : null,  // discounted selling price
                'stock' => rand(15, 100),
                'sku' => 'NP-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'status' => 'active',
                'images' => json_encode([$p['img']]),
                'is_featured' => in_array($p['badge'], ['LIMITED', 'HOT', 'NEW']),
                'is_flash_sale' => $p['badge'] === 'SALE' || $p['badge'] === 'HOT',
                'flash_sale_ends_at' => ($p['badge'] === 'SALE' || $p['badge'] === 'HOT') ? now()->addDays(14) : null,
                'weight' => $p['weight'],
                'sold_count' => $p['reviews'], // use reviews as sold count proxy
                'view_count' => $p['reviews'] * rand(3, 8),
                'rating_avg' => $p['rating'],
                'rating_count' => $p['reviews'],
            ]);
        }

        // ===== PROMOTIONS =====
        Promotion::create([
            'name' => 'Welcome Discount',
            'code' => 'WELCOME10',
            'type' => 'percentage',
            'value' => 10,
            'min_purchase' => 50000,
            'max_discount' => 15000,
            'usage_limit' => 100,
            'per_user_limit' => 1,
            'starts_at' => now(),
            'ends_at' => now()->addMonths(3),
            'is_active' => true,
            'description' => 'Diskon 10% untuk customer baru!',
        ]);

        Promotion::create([
            'name' => 'Free Ongkir',
            'code' => 'FREEONGKIR',
            'type' => 'free_shipping',
            'value' => 0,
            'min_purchase' => 150000,
            'usage_limit' => 50,
            'per_user_limit' => 2,
            'starts_at' => now(),
            'ends_at' => now()->addMonths(1),
            'is_active' => true,
            'description' => 'Gratis ongkir min. belanja Rp 150.000',
        ]);

        Promotion::create([
            'name' => 'NAPIRIPU26',
            'code' => 'NAPIRIPU26',
            'type' => 'percentage',
            'value' => 15,
            'min_purchase' => 80000,
            'max_discount' => 50000,
            'usage_limit' => 200,
            'per_user_limit' => 1,
            'starts_at' => now(),
            'ends_at' => now()->addMonths(2),
            'is_active' => true,
            'description' => 'Diskon 15% — Kode: NAPIRIPU26',
        ]);

        Promotion::create([
            'name' => 'Bundle Hemat',
            'code' => 'BUNDLE15',
            'type' => 'percentage',
            'value' => 15,
            'min_purchase' => 150000,
            'max_discount' => 30000,
            'usage_limit' => 100,
            'per_user_limit' => 3,
            'starts_at' => now(),
            'ends_at' => now()->addMonths(1),
            'is_active' => true,
            'description' => 'Diskon 15% untuk bundle deals!',
        ]);

        Promotion::create([
            'name' => 'Flash Sale Extra',
            'code' => 'FLASH5K',
            'type' => 'fixed',
            'value' => 5000,
            'min_purchase' => 30000,
            'usage_limit' => 500,
            'per_user_limit' => 1,
            'is_active' => false,
            'description' => 'Potongan Rp 5.000 saat flash sale',
        ]);

        // ===== DEMO ORDERS (from admin template matching exactly) =====
        $custUsers = User::where('role', 'customer')->get();
        $prods = Product::all();

        $demoOrders = [
            [
                'order_number' => 'NPR-A1B2C3',
                'user_index' => 0,
                'status' => 'delivered',
                'subtotal' => 159500,
                'shipping_cost' => 0,
                'discount_amount' => 0,
                'total' => 159500,
                'shipping_name' => 'Ayu Lestari',
                'shipping_phone' => '0812-3456-7890',
                'shipping_address' => 'Jl. Sudirman No. 15',
                'shipping_city' => 'Jakarta Selatan',
                'shipping_province' => 'DKI Jakarta',
                'shipping_postal_code' => '12190',
                'shipping_courier' => 'jne',
                'shipping_service' => 'REG',
                'payment_method' => 'BCA Virtual Account',
                'payment_status' => 'paid',
                'shipment_status' => 'delivered',
                'resi' => 'JNE-12345678',
                'items' => [
                    ['product_id' => $prods[0]->id, 'name' => $prods[0]->name, 'price' => 56500, 'qty' => 2],
                    ['product_id' => $prods[16]->id, 'name' => $prods[16]->name, 'price' => 46500, 'qty' => 1],
                ],
            ],
            [
                'order_number' => 'NPR-D4E5F6',
                'user_index' => 1,
                'status' => 'shipped',
                'subtotal' => 182500,
                'shipping_cost' => 15000,
                'discount_amount' => 0,
                'total' => 197500,
                'shipping_name' => 'Budi Santoso',
                'shipping_phone' => '0878-9012-3456',
                'shipping_address' => 'Jl. Dago No. 88',
                'shipping_city' => 'Bandung',
                'shipping_province' => 'Jawa Barat',
                'shipping_postal_code' => '40135',
                'shipping_courier' => 'sicepat',
                'shipping_service' => 'REG',
                'payment_method' => 'GoPay',
                'payment_status' => 'paid',
                'shipment_status' => 'in_transit',
                'resi' => 'SICE-87654321',
                'items' => [
                    ['product_id' => $prods[20]->id, 'name' => $prods[20]->name, 'price' => 182500, 'qty' => 1],
                ],
            ],
            [
                'order_number' => 'NPR-G7H8I9',
                'user_index' => 2,
                'status' => 'processing',
                'subtotal' => 156000,
                'shipping_cost' => 8000,
                'discount_amount' => 0,
                'total' => 164000,
                'shipping_name' => 'Citra Dewi',
                'shipping_phone' => '0856-7890-1234',
                'shipping_address' => 'Jl. Pahlawan No. 22',
                'shipping_city' => 'Surabaya',
                'shipping_province' => 'Jawa Timur',
                'shipping_postal_code' => '60174',
                'shipping_courier' => 'jnt',
                'shipping_service' => 'EZ',
                'payment_method' => 'QRIS',
                'payment_status' => 'pending',
                'shipment_status' => 'pending',
                'resi' => null,
                'items' => [
                    ['product_id' => $prods[5]->id, 'name' => $prods[5]->name, 'price' => 111000, 'qty' => 1],
                    ['product_id' => $prods[31]->id, 'name' => $prods[31]->name, 'price' => 45000, 'qty' => 1],
                ],
            ],
            [
                'order_number' => 'NPR-J1K2L3',
                'user_index' => 0,
                'status' => 'pending',
                'subtotal' => 178000,
                'shipping_cost' => 15000,
                'discount_amount' => 0,
                'total' => 193000,
                'shipping_name' => 'Ayu Lestari',
                'shipping_phone' => '0813-4567-8901',
                'shipping_address' => 'Jl. Malioboro No. 5',
                'shipping_city' => 'Yogyakarta',
                'shipping_province' => 'DI Yogyakarta',
                'shipping_postal_code' => '55271',
                'shipping_courier' => 'jne',
                'shipping_service' => 'REG',
                'payment_method' => 'DANA',
                'payment_status' => 'pending',
                'shipment_status' => 'pending',
                'resi' => null,
                'items' => [
                    ['product_id' => $prods[1]->id, 'name' => $prods[1]->name, 'price' => 178000, 'qty' => 1],
                ],
            ],
            [
                'order_number' => 'NPR-M4N5O6',
                'user_index' => 1,
                'status' => 'processing',
                'subtotal' => 165000,
                'shipping_cost' => 0,
                'discount_amount' => 0,
                'total' => 165000,
                'shipping_name' => 'Budi Santoso',
                'shipping_phone' => '0896-1234-5678',
                'shipping_address' => 'Jl. Thamrin No. 3',
                'shipping_city' => 'Jakarta Pusat',
                'shipping_province' => 'DKI Jakarta',
                'shipping_postal_code' => '10340',
                'shipping_courier' => 'anteraja',
                'shipping_service' => 'REG',
                'payment_method' => 'BNI Virtual Account',
                'payment_status' => 'paid',
                'shipment_status' => 'pending',
                'resi' => null,
                'items' => [
                    ['product_id' => $prods[32]->id, 'name' => $prods[32]->name, 'price' => 56500, 'qty' => 2],
                    ['product_id' => $prods[25]->id, 'name' => $prods[25]->name, 'price' => 52000, 'qty' => 1],
                ],
            ],
            [
                'order_number' => 'NPR-P7Q8R9',
                'user_index' => 3,
                'status' => 'shipped',
                'subtotal' => 293500,
                'shipping_cost' => 12000,
                'discount_amount' => 0,
                'total' => 305500,
                'shipping_name' => 'Dinda Putri',
                'shipping_phone' => '0811-2233-4455',
                'shipping_address' => 'Jl. Dipatiukur No. 12',
                'shipping_city' => 'Bandung',
                'shipping_province' => 'Jawa Barat',
                'shipping_postal_code' => '40132',
                'shipping_courier' => 'jnt',
                'shipping_service' => 'EZ',
                'payment_method' => 'ShopeePay',
                'payment_status' => 'paid',
                'shipment_status' => 'in_transit',
                'resi' => 'JNT-99887766',
                'items' => [
                    ['product_id' => $prods[34]->id, 'name' => $prods[34]->name, 'price' => 179500, 'qty' => 1],
                    ['product_id' => $prods[7]->id, 'name' => $prods[7]->name, 'price' => 114000, 'qty' => 1],
                ],
            ],
        ];

        foreach ($demoOrders as $d) {
            $user = $custUsers[$d['user_index']] ?? $custUsers[0];
            $order = Order::create([
                'order_number' => $d['order_number'],
                'user_id' => $user->id,
                'status' => $d['status'],
                'subtotal' => $d['subtotal'],
                'shipping_cost' => $d['shipping_cost'],
                'discount_amount' => $d['discount_amount'],
                'total' => $d['total'],
                'shipping_name' => $d['shipping_name'],
                'shipping_phone' => $d['shipping_phone'],
                'shipping_address' => $d['shipping_address'],
                'shipping_city' => $d['shipping_city'],
                'shipping_province' => $d['shipping_province'],
                'shipping_postal_code' => $d['shipping_postal_code'],
                'shipping_courier' => $d['shipping_courier'],
                'shipping_service' => $d['shipping_service'],
            ]);

            foreach ($d['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['qty'],
                    'subtotal' => $item['price'] * $item['qty'],
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $d['payment_method'],
                'payment_channel' => str_contains($d['payment_method'], 'VA') ? 'va' : (str_contains($d['payment_method'], 'QRIS') ? 'qris' : 'ewallet'),
                'amount' => $order->total,
                'status' => $d['payment_status'],
                'paid_at' => $d['payment_status'] === 'paid' ? now()->subDays(rand(1, 5)) : null,
            ]);

            Shipment::create([
                'order_id' => $order->id,
                'courier_code' => $d['shipping_courier'],
                'courier_service' => $d['shipping_service'],
                'tracking_number' => $d['resi'],
                'shipping_cost' => $order->shipping_cost,
                'status' => $d['shipment_status'],
                'shipped_at' => in_array($d['shipment_status'], ['in_transit', 'delivered']) ? now()->subDays(2) : null,
                'delivered_at' => $d['shipment_status'] === 'delivered' ? now()->subDay() : null,
            ]);
        }
    }
}
