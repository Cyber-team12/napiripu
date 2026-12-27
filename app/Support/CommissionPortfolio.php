<?php

namespace App\Support;

class CommissionPortfolio
{
    public static function forCommissions(): array
    {
        $portfolio = [];
        foreach (self::ITEMS as $item) {
            unset($item['show_on_home']);
            $portfolio[$item['jenis']][] = $item;
        }

        return $portfolio;
    }

    public static function forHome(): array
    {
        $portfolio = [];
        foreach (self::ITEMS as $item) {
            if (! ($item['show_on_home'] ?? true)) {
                continue;
            }

            $type = $item['jenis'];
            unset($item['jenis'], $item['show_on_home']);
            $item['img'] = '/'.$item['img'];
            $portfolio[$type][] = $item;
        }

        return $portfolio;
    }

    private const ITEMS = [
        [
            'jenis' => 'CHIBI',
            'subcat' => 'Bandana Scarf',
            'group' => 'NCT127',
            'name' => 'Chibi Doll Kpop NCT127',
            'img' => 'images/Commission-Porto/CHIBI/Bandana Scarf/NCT127/Chibi doll kpop NCT127.jpeg',
        ],
        [
            'jenis' => 'CHIBI',
            'subcat' => 'Bandana Scarf',
            'group' => 'NCT127',
            'name' => 'Twilly & Bandana Scarf NCT127',
            'img' => 'images/Commission-Porto/CHIBI/Bandana Scarf/NCT127/Twilly & bandana scarf NCT127.jpeg',
            'show_on_home' => false,
        ],
        [
            'jenis' => 'CHIBI',
            'subcat' => 'Carabiner',
            'group' => 'SEVENTEEN',
            'name' => 'Carabiner Jeonghan',
            'img' => 'images/Commission-Porto/CHIBI/Carabiner/SEVENTEEN/Carabiner_Jeonghan.jpeg',
        ],
        [
            'jenis' => 'CHIBI',
            'subcat' => 'FanArt',
            'group' => 'BLACKPINK',
            'name' => 'BLACKPINK DEADLINE FanArt',
            'img' => 'images/Commission-Porto/CHIBI/FanArt/BLACKPINK/BLACKPINK_DEADLINE.jpeg',
        ],
        [
            'jenis' => 'CHIBI',
            'subcat' => 'FanArt',
            'group' => 'SEVENTEEN',
            'name' => 'Hoshi as Bokuto (Haikyuu)',
            'img' => 'images/Commission-Porto/CHIBI/FanArt/SEVENTEEN/Hoshi_as_Bokuto_Haikyuu.jpeg',
        ],
        [
            'jenis' => 'CHIBI',
            'subcat' => 'Freebies Doll',
            'group' => 'NCT127',
            'name' => 'Haechan Freebies Doll',
            'img' => 'images/Commission-Porto/CHIBI/Freebies Doll/NCT127/Haechan_Doll.jpeg',
        ],
        [
            'jenis' => 'CHIBI',
            'subcat' => 'Handfan',
            'group' => 'BABYMONSTER',
            'name' => 'Rami Handfan',
            'img' => 'images/Commission-Porto/CHIBI/Handfan/BABYMONSTER/Rami.jpeg',
        ],
        [
            'jenis' => 'CHIBI',
            'subcat' => 'Handfan',
            'group' => 'NCT127',
            'name' => 'Jaehyun Handfan',
            'img' => 'images/Commission-Porto/CHIBI/Handfan/NCT127/Jaehyun.jpeg',
            'show_on_home' => false,
        ],
        [
            'jenis' => 'CHIBI',
            'subcat' => 'Keychain',
            'group' => 'BOYNEXTDOOR',
            'name' => 'Taesan Keychain',
            'img' => 'images/Commission-Porto/CHIBI/Keychain/BOYNEXTDOOR/Taesan.jpeg',
        ],
        [
            'jenis' => 'CHIBI',
            'subcat' => 'Mini Lanyard',
            'group' => 'NCT127',
            'name' => 'Haechan Mini Lanyard',
            'img' => 'images/Commission-Porto/CHIBI/Mini Lanyard/NCT127/Haechan.jpeg',
        ],
        [
            'jenis' => 'CHIBI',
            'subcat' => 'Pin Button',
            'group' => 'NCT WISH',
            'name' => 'Pin Button Jaehee & Riku',
            'img' => 'images/Commission-Porto/CHIBI/Pin Button/NCT WISH/Pin_Button_Jaehee_Riku.jpeg',
        ],
        [
            'jenis' => 'CHIBI',
            'subcat' => 'Poster Freebies',
            'group' => 'NCT127',
            'name' => 'Poster Freebies NCT127',
            'img' => 'images/Commission-Porto/CHIBI/Poster Freebies/NCT127/Poster Freebies.jpeg',
            'show_on_home' => false,
        ],
        [
            'jenis' => 'CHIBI',
            'subcat' => 'Standee',
            'group' => 'CORTIS',
            'name' => 'James Standee',
            'img' => 'images/Commission-Porto/CHIBI/Standee/CORTIS/James.jpeg',
        ],
        [
            'jenis' => 'NORMAL',
            'subcat' => 'Cahol',
            'group' => 'WANNAONE',
            'name' => 'Park Jihoon Cahol',
            'img' => 'images/Commission-Porto/NORMAL/Cahol/WANNAONE/Park Jihoon.jpeg',
        ],
        [
            'jenis' => 'NORMAL',
            'subcat' => 'Hand Mirror',
            'group' => 'BTS',
            'name' => 'BTS Arirang Hand Mirror',
            'img' => 'images/Commission-Porto/NORMAL/Hand Mirror/BTS_Arirang.jpeg',
            'show_on_home' => false,
        ],
        [
            'jenis' => 'NORMAL',
            'subcat' => 'ID Holder',
            'group' => 'BTS',
            'name' => 'BTS Arirang ID Holder',
            'img' => 'images/Commission-Porto/NORMAL/ID Holder/BTS/BTS_Arirang.jpeg',
        ],
        [
            'jenis' => 'NORMAL',
            'subcat' => 'Lanyard',
            'group' => 'NCT127',
            'name' => 'Lanyard NCT127',
            'img' => 'images/Commission-Porto/NORMAL/Lanyard/NCT127/Lanyard NCT12.jpeg',
        ],
        [
            'jenis' => 'NORMAL',
            'subcat' => 'Photocard Holder',
            'group' => 'BTS',
            'name' => 'Photocard Holder BTS Arirang',
            'img' => 'images/Commission-Porto/NORMAL/Photocard Holder/BTS/Photocard_Holder_BTS_Arirang.jpeg',
        ],
        [
            'jenis' => 'NORMAL',
            'subcat' => 'Pin Button',
            'group' => 'SEVENTEEN',
            'name' => 'Pin Button Jeonghan & Joshua',
            'img' => 'images/Commission-Porto/NORMAL/Pin Button/SEVENTEEN/Pin Button_Jeonghan_Joshua.jpeg',
        ],
        [
            'jenis' => 'NORMAL',
            'subcat' => 'Sticker Sheet',
            'group' => 'iKON',
            'name' => 'iKON Sticker Sheet',
            'img' => 'images/Commission-Porto/NORMAL/Sticker Sheet/iKON/iKON.jpeg',
        ],
        [
            'jenis' => 'NORMAL',
            'subcat' => 'Sticker Sheet',
            'group' => 'LNGSHOT',
            'name' => 'LNGSHOT Sticker Sheet',
            'img' => 'images/Commission-Porto/NORMAL/Sticker Sheet/LNGSHOT/LNGSHOT.jpeg',
        ],
    ];
}
