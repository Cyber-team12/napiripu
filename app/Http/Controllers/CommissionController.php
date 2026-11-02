<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CommissionController extends Controller
{
    public function index()
    {
        $porto = [
            'CHIBI' => [
                ['jenis' => 'CHIBI', 'subcat' => 'Bandana Scarf', 'group' => 'NCT127', 'name' => 'Chibi Doll Kpop NCT127', 'img' => 'images/Commission-Porto/CHIBI/Bandana Scarf/NCT127/Chibi doll kpop NCT127.jpeg'],
                ['jenis' => 'CHIBI', 'subcat' => 'Bandana Scarf', 'group' => 'NCT127', 'name' => 'Twilly & Bandana Scarf NCT127', 'img' => 'images/Commission-Porto/CHIBI/Bandana Scarf/NCT127/Twilly & bandana scarf NCT127.jpeg'],
                ['jenis' => 'CHIBI', 'subcat' => 'Carabiner', 'group' => 'SEVENTEEN', 'name' => 'Carabiner Jeonghan', 'img' => 'images/Commission-Porto/CHIBI/Carabiner/SEVENTEEN/Carabiner_Jeonghan.jpeg'],
                ['jenis' => 'CHIBI', 'subcat' => 'FanArt', 'group' => 'BLACKPINK', 'name' => 'BLACKPINK DEADLINE FanArt', 'img' => 'images/Commission-Porto/CHIBI/FanArt/BLACKPINK/BLACKPINK_DEADLINE.jpeg'],
                ['jenis' => 'CHIBI', 'subcat' => 'FanArt', 'group' => 'SEVENTEEN', 'name' => 'Hoshi as Bokuto (Haikyuu)', 'img' => 'images/Commission-Porto/CHIBI/FanArt/SEVENTEEN/Hoshi_as_Bokuto_Haikyuu.jpeg'],
                ['jenis' => 'CHIBI', 'subcat' => 'Freebies Doll', 'group' => 'NCT127', 'name' => 'Haechan Freebies Doll', 'img' => 'images/Commission-Porto/CHIBI/Freebies Doll/NCT127/Haechan_Doll.jpeg'],
                ['jenis' => 'CHIBI', 'subcat' => 'Handfan', 'group' => 'BABYMONSTER', 'name' => 'Rami Handfan', 'img' => 'images/Commission-Porto/CHIBI/Handfan/BABYMONSTER/Rami.jpeg'],
                ['jenis' => 'CHIBI', 'subcat' => 'Handfan', 'group' => 'NCT127', 'name' => 'Jaehyun Handfan', 'img' => 'images/Commission-Porto/CHIBI/Handfan/NCT127/Jaehyun.jpeg'],
                ['jenis' => 'CHIBI', 'subcat' => 'Keychain', 'group' => 'BOYNEXTDOOR', 'name' => 'Taesan Keychain', 'img' => 'images/Commission-Porto/CHIBI/Keychain/BOYNEXTDOOR/Taesan.jpeg'],
                ['jenis' => 'CHIBI', 'subcat' => 'Mini Lanyard', 'group' => 'NCT127', 'name' => 'Haechan Mini Lanyard', 'img' => 'images/Commission-Porto/CHIBI/Mini Lanyard/NCT127/Haechan.jpeg'],
                ['jenis' => 'CHIBI', 'subcat' => 'Pin Button', 'group' => 'NCT WISH', 'name' => 'Pin Button Jaehee & Riku', 'img' => 'images/Commission-Porto/CHIBI/Pin Button/NCT WISH/Pin_Button_Jaehee_Riku.jpeg'],
                ['jenis' => 'CHIBI', 'subcat' => 'Poster Freebies', 'group' => 'NCT127', 'name' => 'Poster Freebies NCT127', 'img' => 'images/Commission-Porto/CHIBI/Poster Freebies/NCT127/Poster Freebies.jpeg'],
                ['jenis' => 'CHIBI', 'subcat' => 'Standee', 'group' => 'CORTIS', 'name' => 'James Standee', 'img' => 'images/Commission-Porto/CHIBI/Standee/CORTIS/James.jpeg'],
            ],
            'NORMAL' => [
                ['jenis' => 'NORMAL', 'subcat' => 'Cahol', 'group' => 'WANNAONE', 'name' => 'Park Jihoon Cahol', 'img' => 'images/Commission-Porto/NORMAL/Cahol/WANNAONE/Park Jihoon.jpeg'],
                ['jenis' => 'NORMAL', 'subcat' => 'Hand Mirror', 'group' => 'BTS', 'name' => 'BTS Arirang Hand Mirror', 'img' => 'images/Commission-Porto/NORMAL/Hand Mirror/BTS_Arirang.jpeg'],
                ['jenis' => 'NORMAL', 'subcat' => 'ID Holder', 'group' => 'BTS', 'name' => 'BTS Arirang ID Holder', 'img' => 'images/Commission-Porto/NORMAL/ID Holder/BTS/BTS_Arirang.jpeg'],
                ['jenis' => 'NORMAL', 'subcat' => 'Lanyard', 'group' => 'NCT127', 'name' => 'Lanyard NCT127', 'img' => 'images/Commission-Porto/NORMAL/Lanyard/NCT127/Lanyard NCT12.jpeg'],
                ['jenis' => 'NORMAL', 'subcat' => 'Photocard Holder', 'group' => 'BTS', 'name' => 'Photocard Holder BTS Arirang', 'img' => 'images/Commission-Porto/NORMAL/Photocard Holder/BTS/Photocard_Holder_BTS_Arirang.jpeg'],
                ['jenis' => 'NORMAL', 'subcat' => 'Pin Button', 'group' => 'SEVENTEEN', 'name' => 'Pin Button Jeonghan & Joshua', 'img' => 'images/Commission-Porto/NORMAL/Pin Button/SEVENTEEN/Pin Button_Jeonghan_Joshua.jpeg'],
                ['jenis' => 'NORMAL', 'subcat' => 'Sticker Sheet', 'group' => 'iKON', 'name' => 'iKON Sticker Sheet', 'img' => 'images/Commission-Porto/NORMAL/Sticker Sheet/iKON/iKON.jpeg'],
                ['jenis' => 'NORMAL', 'subcat' => 'Sticker Sheet', 'group' => 'LNGSHOT', 'name' => 'LNGSHOT Sticker Sheet', 'img' => 'images/Commission-Porto/NORMAL/Sticker Sheet/LNGSHOT/LNGSHOT.jpeg'],
            ],
        ];

        $pricelist = [
            'chibi' => [
                ['merch' => 'Keychain Acrylic', 'price' => 35000],
                ['merch' => 'Standee Acrylic', 'price' => 40000],
                ['merch' => 'Pin Button', 'price' => 25000],
                ['merch' => 'Sticker Sheet', 'price' => 30000],
                ['merch' => 'Handfan', 'price' => 35000],
                ['merch' => 'FanArt (Digital)', 'price' => 50000],
            ],
            'normal' => [
                ['merch' => 'Keychain Acrylic', 'price' => 55000],
                ['merch' => 'Standee Acrylic', 'price' => 60000],
                ['merch' => 'Pin Button', 'price' => 35000],
                ['merch' => 'Sticker Sheet', 'price' => 45000],
                ['merch' => 'ID Holder / Cahol', 'price' => 65000],
                ['merch' => 'FanArt (Digital)', 'price' => 70000],
            ],
        ];

        return Inertia::render('Customer/Commission', [
            'porto' => $porto,
            'portoJenis' => ['CHIBI', 'NORMAL'],
            'pricelist' => $pricelist,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:chibi,normal',
            'style' => 'required|in:half_body,full_body',
            'person_count' => 'required|integer|min:1|max:5',
            'background' => 'required|in:plain,custom',
            'description' => 'required|string|max:1000',
            'reference_images' => 'nullable|array|max:5',
            'reference_images.*' => 'image|max:5120',
        ]);

        $referenceImages = [];
        if ($request->hasFile('reference_images')) {
            foreach ($request->file('reference_images') as $file) {
                $referenceImages[] = $file->store('commissions/references', 'public');
            }
        }

        // Calculate price
        $basePrice = $request->type === 'chibi' ? 35000 : 55000;
        if ($request->style === 'full_body') {
            $basePrice += 15000;
        }
        $totalPrice = $basePrice * $request->person_count;
        if ($request->background === 'custom') {
            $totalPrice += 20000;
        }

        $commission = Commission::create([
            'user_id' => $request->user()->id,
            'commission_number' => 'CM-' . strtoupper(Str::random(8)),
            'type' => $request->type,
            'style' => $request->style,
            'person_count' => $request->person_count,
            'background' => $request->background,
            'description' => $request->description,
            'reference_images' => $referenceImages,
            'base_price' => $basePrice,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan commission berhasil dibuat!');
    }
}
