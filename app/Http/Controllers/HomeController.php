<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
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
                'flashSaleProducts' => Product::where('status', 'active')
                    ->where('is_flash_sale', true)
                    ->whereNotNull('flash_sale_ends_at')
                    ->where('flash_sale_ends_at', '>', now())
                    ->with('category')
                    ->limit(8)
                    ->get()
                    ->toArray(),
                'featuredProducts' => Product::where('status', 'active')
                    ->where('is_featured', true)
                    ->with('category')
                    ->limit(8)
                    ->get()
                    ->toArray(),
                'activePromo' => Promotion::where('is_active', true)
                    ->where(function ($q) {
                        $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
                    })
                    ->where(function ($q) {
                        $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
                    })
                    ->select(['id', 'name', 'type', 'value', 'ends_at', 'description'])
                    ->first()
                    ?->toArray(),
            ];
        });

        $categories = $storefront['categories'];
        $allProducts = $storefront['allProducts'];
        $flashSaleProducts = $storefront['flashSaleProducts'];
        $featuredProducts = $storefront['featuredProducts'];
        $activePromo = $storefront['activePromo'];

        // Hero photos for conveyor
        $heroPhotos = [
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztg-mfc49bp9soi171@resize_w900_nl.webp',
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0g-mdela9ib4ya446.webp',
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224o-mhovryctsdfobc@resize_w900_nl.webp',
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Cahol Carat_s Home & Headliner/id-11134207-7rbk0-maibwwfi8l88eb@resize_w900_nl.webp',
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztf-mtknc51xpp1g23@resize_w900_nl.webp',
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wj-mpa9euxgvjf04d@resize_w900_nl.webp',
        ];

        // Bundle deals
        $bundles = [
            [
                'name' => 'BabyTEEN Starter Pack',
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

        // Commission portfolio
        $commissionPorto = [
            'CHIBI' => [
                ['subcat' => 'Bandana Scarf', 'group' => 'NCT127', 'name' => 'Chibi Doll Kpop NCT127', 'img' => '/images/Commission-Porto/CHIBI/Bandana Scarf/NCT127/Chibi doll kpop NCT127.jpeg'],
                ['subcat' => 'Carabiner', 'group' => 'SEVENTEEN', 'name' => 'Carabiner Jeonghan', 'img' => '/images/Commission-Porto/CHIBI/Carabiner/SEVENTEEN/Carabiner_Jeonghan.jpeg'],
                ['subcat' => 'FanArt', 'group' => 'BLACKPINK', 'name' => 'BLACKPINK DEADLINE FanArt', 'img' => '/images/Commission-Porto/CHIBI/FanArt/BLACKPINK/BLACKPINK_DEADLINE.jpeg'],
                ['subcat' => 'FanArt', 'group' => 'SEVENTEEN', 'name' => 'Hoshi as Bokuto (Haikyuu)', 'img' => '/images/Commission-Porto/CHIBI/FanArt/SEVENTEEN/Hoshi_as_Bokuto_Haikyuu.jpeg'],
                ['subcat' => 'Freebies Doll', 'group' => 'NCT127', 'name' => 'Haechan Freebies Doll', 'img' => '/images/Commission-Porto/CHIBI/Freebies Doll/NCT127/Haechan_Doll.jpeg'],
                ['subcat' => 'Handfan', 'group' => 'BABYMONSTER', 'name' => 'Rami Handfan', 'img' => '/images/Commission-Porto/CHIBI/Handfan/BABYMONSTER/Rami.jpeg'],
                ['subcat' => 'Keychain', 'group' => 'BOYNEXTDOOR', 'name' => 'Taesan Keychain', 'img' => '/images/Commission-Porto/CHIBI/Keychain/BOYNEXTDOOR/Taesan.jpeg'],
                ['subcat' => 'Mini Lanyard', 'group' => 'NCT127', 'name' => 'Haechan Mini Lanyard', 'img' => '/images/Commission-Porto/CHIBI/Mini Lanyard/NCT127/Haechan.jpeg'],
                ['subcat' => 'Pin Button', 'group' => 'NCT WISH', 'name' => 'Pin Button Jaehee & Riku', 'img' => '/images/Commission-Porto/CHIBI/Pin Button/NCT WISH/Pin_Button_Jaehee_Riku.jpeg'],
                ['subcat' => 'Standee', 'group' => 'CORTIS', 'name' => 'James Standee', 'img' => '/images/Commission-Porto/CHIBI/Standee/CORTIS/James.jpeg'],
            ],
            'NORMAL' => [
                ['subcat' => 'Cahol', 'group' => 'WANNAONE', 'name' => 'Park Jihoon Cahol', 'img' => '/images/Commission-Porto/NORMAL/Cahol/WANNAONE/Park Jihoon.jpeg'],
                ['subcat' => 'ID Holder', 'group' => 'BTS', 'name' => 'BTS Arirang ID Holder', 'img' => '/images/Commission-Porto/NORMAL/ID Holder/BTS/BTS_Arirang.jpeg'],
                ['subcat' => 'Lanyard', 'group' => 'NCT127', 'name' => 'Lanyard NCT127', 'img' => '/images/Commission-Porto/NORMAL/Lanyard/NCT127/Lanyard NCT12.jpeg'],
                ['subcat' => 'Photocard Holder', 'group' => 'BTS', 'name' => 'Photocard Holder BTS Arirang', 'img' => '/images/Commission-Porto/NORMAL/Photocard Holder/BTS/Photocard_Holder_BTS_Arirang.jpeg'],
                ['subcat' => 'Pin Button', 'group' => 'SEVENTEEN', 'name' => 'Pin Button Jeonghan & Joshua', 'img' => '/images/Commission-Porto/NORMAL/Pin Button/SEVENTEEN/Pin Button_Jeonghan_Joshua.jpeg'],
                ['subcat' => 'Sticker Sheet', 'group' => 'iKON', 'name' => 'iKON Sticker Sheet', 'img' => '/images/Commission-Porto/NORMAL/Sticker Sheet/iKON/iKON.jpeg'],
                ['subcat' => 'Sticker Sheet', 'group' => 'LNGSHOT', 'name' => 'LNGSHOT Sticker Sheet', 'img' => '/images/Commission-Porto/NORMAL/Sticker Sheet/LNGSHOT/LNGSHOT.jpeg'],
            ],
        ];

        // Testimoni gallery
        $testiGallery = [];
        for ($i = 1; $i <= 32; $i++) {
            $timestamps = [
                '161903','161933','161939','162011','162020','162031','162038','162044',
                '162053','162101','162110','162118','162126','162135','162142','162148',
                '162156','162211','162224','162231','162237','162244','162250','162256',
                '162304','162311','162319','162325','162332','162338','162345','162353',
            ];
            if (isset($timestamps[$i - 1])) {
                $testiGallery[] = '/images/Testi/Instagram/Screenshot 2026-10-19 ' . $timestamps[$i - 1] . '.png';
            }
        }

        // Contact gates
        $gates = [
            ['code' => 'IG', 'label' => 'INSTAGRAM', 'value' => '@napiripu', 'url' => 'https://www.instagram.com/napiripu'],
            ['code' => 'WA', 'label' => 'WHATSAPP', 'value' => '+62 812-3456-7890', 'url' => 'https://wa.me/6281234567890'],
            ['code' => 'TK', 'label' => 'TIKTOK', 'value' => '@napiripu', 'url' => 'https://www.tiktok.com/@napiripu'],
            ['code' => 'EM', 'label' => 'EMAIL', 'value' => 'hello@napiripu.com', 'url' => 'mailto:hello@napiripu.com'],
        ];

        // Announcements
        $announcements = [
            ['text' => 'NEW · SEVENTEEN BabyTEEN Drops — Pre-order dibuka', 'color' => 'pk'],
            ['text' => 'COMMISSION · Open slot ilustrasi chibi & custom fanmade merch', 'color' => 'bl'],
            ['text' => 'RESTOCK · Wonwoo Gamer Cat tersedia dalam jumlah terbatas', 'color' => 'pk'],
            ['text' => 'SHIPPING · Cek ongkir real-time ke seluruh Indonesia saat checkout', 'color' => 'bl'],
        ];

        $dropDate = '2026-11-15T20:00:00+09:00';

        return Inertia::render('Customer/Home', [
            'categories' => $categories,
            'allProducts' => $allProducts,
            'featuredProducts' => $featuredProducts,
            'flashSaleProducts' => $flashSaleProducts,
            'activePromo' => $activePromo,
            'heroPhotos' => $heroPhotos,
            'bundles' => $bundles,
            'commissionPorto' => $commissionPorto,
            'testiGallery' => $testiGallery,
            'gates' => $gates,
            'announcements' => $announcements,
            'dropDate' => $dropDate,
        ]);
    }
}
