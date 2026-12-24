<?php

namespace App\Support;

class CommissionCatalog
{
    public const ACCESSORIES_FEE = 5000;
    public const RUSH_RATE = 0.5;
    public const DEFAULT_MAX_REVISIONS = 3;

    public const TYPES = ['chibi', 'normal'];
    public const STYLES = ['headshot', 'half_body', 'full_body'];
    public const USAGE_TYPES = ['personal', 'commercial'];
    public const BACKGROUNDS = ['plain', 'simple', 'custom'];
    public const STATUSES = ['pending', 'accepted', 'in_progress', 'revision', 'completed', 'cancelled'];

    /**
     * Official NAPIRIPU commission price guide per art style & crop (Personal Use).
     *
     * @return array<string, array<int, array<string, int|string>>>
     */
    public static function pricelist(): array
    {
        return [
            'chibi' => [
                [
                    'key' => 'headshot',
                    'label' => 'Headshot',
                    'merch' => 'Chibi Headshot',
                    'price' => 55000,
                    'desc' => 'Potret kepala hingga bahu bergaya chibi',
                ],
                [
                    'key' => 'half_body',
                    'label' => 'Half Body',
                    'merch' => 'Chibi Half Body',
                    'price' => 70000,
                    'desc' => 'Ilustrasi setengah badan hingga pinggang',
                ],
                [
                    'key' => 'full_body',
                    'label' => 'Full Body',
                    'merch' => 'Chibi Full Body',
                    'price' => 85000,
                    'desc' => 'Ilustrasi penuh seluruh badan bergaya chibi',
                ],
            ],
            'normal' => [
                [
                    'key' => 'headshot',
                    'label' => 'Headshot',
                    'merch' => 'Normal Headshot',
                    'price' => 55000,
                    'desc' => 'Potret kepala hingga bahu proporsi normal',
                ],
                [
                    'key' => 'half_body',
                    'label' => 'Half Body',
                    'merch' => 'Normal Half Body',
                    'price' => 90000,
                    'desc' => 'Ilustrasi setengah badan detail normal',
                ],
                [
                    'key' => 'full_body',
                    'label' => 'Full Body',
                    'merch' => 'Normal Full Body',
                    'price' => 120000,
                    'desc' => 'Ilustrasi penuh seluruh badan detail normal',
                ],
            ],
        ];
    }

    /**
     * Allowed local avatar preset paths for customer profiles.
     *
     * @return array<int, string>
     */
    public static function avatarPresets(): array
    {
        return [
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wj-mpa9euxgvjf04d@resize_w900_nl.webp',
            '/images/Commission-Porto/CHIBI/Carabiner/SEVENTEEN/Carabiner_Jeonghan.jpeg',
            '/images/Commission-Porto/CHIBI/FanArt/SEVENTEEN/Hoshi_as_Bokuto_Haikyuu.jpeg',
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztf-mtknc51xpp1g23@resize_w900_nl.webp',
            '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0g-mdela9ib4ya446.webp',
        ];
    }

    /**
     * Output / merch services from NAPIRIPU Commission sheet & Terms & Conditions.
     *
     * @return array<int, array<string, string>>
     */
    public static function services(): array
    {
        return [
            ['key' => 'kpop_fanart', 'label' => 'K-Pop Fanart', 'hint' => 'Ilustrasi idol/bias favoritmu'],
            ['key' => 'keychain', 'label' => 'Keychain', 'hint' => 'Siap untuk gantungan kunci akrilik'],
            ['key' => 'carabiner', 'label' => 'Carabiner', 'hint' => 'Desain kustom gantungan carabiner'],
            ['key' => 'cahol', 'label' => 'Cahol / PC Holder', 'hint' => 'Photocard holder & frame kustom'],
            ['key' => 'shopping_bag', 'label' => 'Shopping Bag', 'hint' => 'Ilustrasi tote/shopping bag'],
            ['key' => 'freebies', 'label' => 'Freebies & Merch', 'hint' => 'Paket freebies konser/event'],
            ['key' => 'portrait', 'label' => 'Personal Portrait', 'hint' => 'Potret diri, teman, atau keluarga'],
            ['key' => 'pet_animal', 'label' => 'Pet / Animal', 'hint' => 'Ilustrasi hewan peliharaan'],
            ['key' => 'couple', 'label' => 'Couple Illustration', 'hint' => 'Ilustrasi pasangan/duo (min. 2 karakter disarankan)'],
            ['key' => 'other_design', 'label' => 'Design Poster / IG Feeds', 'hint' => 'Poster event, feed Instagram, dan desain lain'],
        ];
    }

    /**
     * Background pricing options.
     *
     * @return array<int, array<string, int|string>>
     */
    public static function backgrounds(): array
    {
        return [
            [
                'key' => 'plain',
                'label' => 'Solid Color / Transparan',
                'fee' => 0,
                'desc' => 'Latar warna polos atau PNG transparan',
            ],
            [
                'key' => 'simple',
                'label' => 'Latar Sederhana / Properti',
                'fee' => 5000,
                'desc' => 'Tambahan dekorasi/latar ringan (+Rp 5.000+)',
            ],
            [
                'key' => 'custom',
                'label' => 'Custom Background Detail',
                'fee' => 20000,
                'desc' => 'Ilustrasi latar khusus penuh sesuai request (+Rp 20.000+)',
            ],
        ];
    }

    /**
     * Terms & Conditions and DO/DON'T rules extracted from NAPIRIPU official sheet.
     *
     * @return array<string, mixed>
     */
    public static function terms(): array
    {
        return [
            'working_days' => '7–10 hari kerja (tergantung antrean)',
            'max_revisions' => self::DEFAULT_MAX_REVISIONS,
            'file_formats' => 'Soft file JPEG / PNG dikirim via Google Drive atau Email',
            'payment_note' => 'DP 50% atau pelunasan setelah pengajuan disetujui Admin (QRIS / Transfer Bank)',
            'do_list' => [
                'Fanart (K-Pop & lainnya)',
                'Freebies & Merchandise',
                'Personal Portrait',
                'Pet / Animal',
                'Couple',
            ],
            'dont_list' => [
                'NSFW / Nude',
                'Gore / Blood',
                'BL / GL',
            ],
            'rules' => [
                'Harga pada pricelist berlaku untuk Personal Use; kebutuhan Commercial Use akan dikonfirmasi Admin sebelum pengerjaan.',
                'In Rush (prioritas cepat) dikenakan biaya tambahan mulai dari 50%.',
                'Tambahan aksesori & latar belakang mulai dari Rp 5.000 (menyesuaikan tingkat detail).',
                'Estimasi waktu pengerjaan 7–10 hari kerja mengikuti antrean yang masuk.',
                'Maksimal 3x revisi minor; revisi melebihi batas dikenakan biaya tambahan.',
                'Pembatalan setelah pesanan disetujui/diproses tidak dapat direfund (Cancel = No Refund).',
                'Dilarang keras menggunakan, melatih, atau menghasilkan ulang hasil karya ke dalam AI (Anti-AI Policy).',
            ],
        ];
    }

    /**
     * Calculate unit base price and full breakdown matching server-side rules.
     *
     * @return array<string, int>
     */
    public static function calculateBreakdown(
        string $type,
        string $style,
        int $personCount,
        string $background,
        bool $addAccessories = false,
        bool $isRush = false
    ): array {
        $pricelist = self::pricelist();
        $unitPrice = 70000;

        foreach ($pricelist[$type] ?? $pricelist['chibi'] as $tier) {
            if ($tier['key'] === $style) {
                $unitPrice = (int) $tier['price'];
                break;
            }
        }

        $bgFee = 0;
        foreach (self::backgrounds() as $bg) {
            if ($bg['key'] === $background) {
                $bgFee = (int) $bg['fee'];
                break;
            }
        }

        $safeCount = max(1, $personCount);
        $characterSubtotal = $unitPrice * $safeCount;
        $accessoriesFee = $addAccessories ? self::ACCESSORIES_FEE : 0;
        $subtotalBeforeRush = $characterSubtotal + $bgFee + $accessoriesFee;
        $rushFee = $isRush ? (int) round($subtotalBeforeRush * self::RUSH_RATE) : 0;

        return [
            'base_price' => $unitPrice,
            'character_subtotal' => $characterSubtotal,
            'background_fee' => $bgFee,
            'accessories_fee' => $accessoriesFee,
            'rush_fee' => $rushFee,
            'total_price' => $subtotalBeforeRush + $rushFee,
        ];
    }
}
