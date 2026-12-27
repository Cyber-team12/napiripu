<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Support\CommissionPortfolio;
use App\Support\SafeCache;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $storefront = SafeCache::remember(SafeCache::KEY_STOREFRONT, 300, function () {
            return [
                'categories' => Category::where('is_active', true)
                    ->orderBy('sort_order')
                    ->get()
                    ->toArray(),
                'allProducts' => Product::where('status', 'active')
                    ->with('category')
                    ->orderBy('id')
                    ->get()
                    ->toArray(),
                'featuredProducts' => Product::where('status', 'active')
                    ->where('is_featured', true)
                    ->with('category')
                    ->limit(8)
                    ->get()
                    ->toArray(),
            ];
        });

        $heroPhotos = [
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztg-mfc49bp9soi171@resize_w900_nl.webp',
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0g-mdela9ib4ya446.webp',
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224o-mhovryctsdfobc@resize_w900_nl.webp',
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Cahol Carat_s Home & Headliner/id-11134207-7rbk0-maibwwfi8l88eb@resize_w900_nl.webp',
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztf-mtknc51xpp1g23@resize_w900_nl.webp',
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wj-mpa9euxgvjf04d@resize_w900_nl.webp',
        ];

        $bundles = [
            [
                'name' => 'BabyTEEN Starter Pack',
                'sku' => 'NP-0006',
                'items' => 'Photocard + Sticker + Mini Poster',
                'price' => 155000,
                'origPrice' => 205000,
                'img' => '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81zto-mtknc524w747b3@resize_w900_nl.webp',
                'group' => 'SEVENTEEN · BabyTEEN',
            ],
            [
                'name' => 'Wonwoo Edition Bundle',
                'items' => 'Birthday Set + Gamer Cat Set',
                'price' => 295000,
                'origPrice' => 320000,
                'img' => '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81zto-mfc49bon0cul75.webp',
                'group' => 'SEVENTEEN · Wonwoo',
            ],
            [
                'name' => 'SVT Wizard Collection',
                'items' => 'Album + Photocard Set + Poster',
                'price' => 375000,
                'origPrice' => 475000,
                'img' => '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0o-mdela9ibbz4c97.webp',
                'group' => 'SEVENTEEN · Wizard',
            ],
        ];

        $products = collect($storefront['allProducts']);
        $productsBySku = $products->keyBy('sku');
        $flashSaleProducts = $products->where('is_flash_sale', true)
            ->where('flash_sale_ends_at', '>', now()->toJSON())
            ->sortBy('flash_sale_ends_at')
            ->take(8)->values();
        $activePromo = Promotion::available()->orderBy('id')
            ->first(['id', 'name', 'type', 'value', 'ends_at', 'description']);

        foreach ($bundles as $index => $bundle) {
            $product = isset($bundle['sku']) ? $productsBySku->get($bundle['sku']) : null;
            $bundles[$index]['product_id'] = $product && $product['stock'] > 0
                && ($product['sale_price'] ?? $product['price']) === $bundle['price']
                ? $product['id']
                : null;
        }

        $screenshotTimes = [
            '161903', '161933', '161939', '162011', '162020', '162031', '162038', '162044',
            '162053', '162101', '162110', '162118', '162126', '162135', '162142', '162148',
            '162156', '162211', '162224', '162231', '162237', '162244', '162250', '162256',
            '162304', '162311', '162319', '162325', '162332', '162338', '162345', '162353',
        ];
        $testiGallery = [];
        foreach ($screenshotTimes as $time) {
            $testiGallery[] = '/images/Testi/Instagram/Screenshot 2026-10-19 '.$time.'.png';
        }

        $gates = [
            ['code' => 'IG', 'label' => 'INSTAGRAM', 'value' => '@napiripu', 'url' => 'https://www.instagram.com/napiripu'],
            ['code' => 'WA', 'label' => 'WHATSAPP', 'value' => '+62 812-3456-7890', 'url' => 'https://wa.me/6281234567890'],
            ['code' => 'TK', 'label' => 'TIKTOK', 'value' => '@napiripu', 'url' => 'https://www.tiktok.com/@napiripu'],
            ['code' => 'EM', 'label' => 'EMAIL', 'value' => 'hello@napiripu.com', 'url' => 'mailto:hello@napiripu.com'],
        ];

        $announcements = [
            ['text' => 'NEW · SEVENTEEN BabyTEEN Drops — Pre-order dibuka', 'color' => 'pk'],
            ['text' => 'COMMISSION · Open slot ilustrasi chibi & custom fanmade merch', 'color' => 'bl'],
            ['text' => 'RESTOCK · Wonwoo Gamer Cat tersedia dalam jumlah terbatas', 'color' => 'pk'],
            ['text' => 'SHIPPING · Cek ongkir real-time ke seluruh Indonesia saat checkout', 'color' => 'bl'],
        ];

        return Inertia::render('Customer/Home', [
            'categories' => $storefront['categories'],
            'allProducts' => $storefront['allProducts'],
            'featuredProducts' => $storefront['featuredProducts'],
            'flashSaleProducts' => $flashSaleProducts,
            'activePromo' => $activePromo,
            'heroPhotos' => $heroPhotos,
            'bundles' => $bundles,
            'commissionPorto' => CommissionPortfolio::forHome(),
            'testiGallery' => $testiGallery,
            'gates' => $gates,
            'announcements' => $announcements,
            'dropDate' => $flashSaleProducts->first()['flash_sale_ends_at'] ?? null,
        ]);
    }
}
