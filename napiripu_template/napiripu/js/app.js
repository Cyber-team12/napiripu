/* ════════════════════════════════════════════════════════════
   NAPIRIPU. — K-Pop Merch Store  ·  app.js
   · Real image paths from /images/ folder
   · Multi-step checkout: Lokasi + Ongkir → Pembayaran → Pesan
   · Order tracking (Lacak Pengiriman)
   ════════════════════════════════════════════════════════════ */

const CFG = {
  /* Marquee pengumuman atas */
  announcements: [
    {text:'🔥 NEW! SEVENTEEN BabyTEEN Drops — Pre-order sekarang!', color:'pk'},
    {text:'⚡ FLASH Sale 40% OFF — Kode: NAPIRIPU26', color:'bl'},
    {text:'🚚 Gratis ongkir min. Rp150.000 ke seluruh Indonesia', color:'pk'},
    {text:'✦ Wonwoo Gamer Cat restock — Stok terbatas!', color:'bl'},
    {text:'🎁 Member baru? Bonus photocard gratis di pesanan pertama', color:'pk'},
  ],
  ticker: ['✦ FLASH SALE — DISKON 40%','✦ GRATIS ONGKIR MIN. Rp150.000','✦ KODE: NAPIRIPU26 — 15% OFF','✦ MEMBER BARU BONUS PHOTOCARD','✦ PRE-ORDER ALBUM OPEN!'],

  /* Hero conveyor — gambar asli dari folder Shopee (dijual) */
  heroPhotos: [
    'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztg-mfc49bp9soi171@resize_w900_nl.webp',
    'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0g-mdela9ib4ya446.webp',
    'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224o-mhovryctsdfobc@resize_w900_nl.webp',
    'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Cahol Carat_s Home & Headliner/id-11134207-7rbk0-maibwwfi8l88eb@resize_w900_nl.webp',
    'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztf-mtknc51xpp1g23@resize_w900_nl.webp',
    'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wj-mpa9euxgvjf04d@resize_w900_nl.webp',
  ],

  dropDate: '2026-11-15T20:00:00+09:00',

  /* Kategori = nama bundle dari folder Shopee (Dijual) */
  categories: ['Semua','BabyTEEN','Cahol','Chill Chill!','Going SVT Animal','SVT Wizard','Wonwoo Edition'],

  /* 36 produk asli dari folder Shopee (Dijual) — nama & jenis dianalisa via VLM */
  products: [
    {id:1, name:'Keychain Acrylic BabyTEEN Set', group:'SEVENTEEN', cat:'BabyTEEN', price:56500, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztf-mtknc51xpp1g23@resize_w900_nl.webp', badge:'SALE', rating:4.9, reviews:81, weight:100},
    {id:2, name:'Bundle Set Merchandise BabyTEEN', group:'SEVENTEEN', cat:'BabyTEEN', price:178000, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztg-mtknc5d0vg96b6.webp', badge:'NEW', rating:4.7, reviews:112, weight:380},
    {id:3, name:'Keychain Acrylic BabyTEEN SVT', group:'SEVENTEEN', cat:'BabyTEEN', price:59500, origPrice:74375, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztj-mtknc4zvi0w7e7@resize_w900_nl.webp', badge:'HOT', rating:4.8, reviews:143, weight:100},
    {id:4, name:'Keychain Acrylic BabyTEEN Set (Sealed)', group:'SEVENTEEN', cat:'BabyTEEN', price:61000, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81zto-mtknc524w747b3@resize_w900_nl.webp', badge:'', rating:5, reviews:174, weight:100},
    {id:5, name:'Keychain Acrylic SVT BabyTEEN Set', group:'SEVENTEEN', cat:'BabyTEEN', price:62500, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134207-81ztk-mtklk86lu4n9e2.webp', badge:'SALE', rating:4.6, reviews:205, weight:100},
    {id:6, name:'Photocard Holder SVT Carat\'s Home & Headliner', group:'SEVENTEEN', cat:'Cahol', price:111000, origPrice:138750, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Cahol Carat_s Home & Headliner/id-11134207-7rbk0-maibwwfi8l88eb@resize_w900_nl.webp', badge:'LIMITED', rating:4.9, reviews:236, weight:180},
    {id:7, name:'Clear Photocard Holder Carat\'s Home & Headliner', group:'SEVENTEEN', cat:'Cahol', price:112500, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Cahol Carat_s Home & Headliner/id-11134207-7rbk3-maibwwf8adt795@resize_w900_nl.webp', badge:'SALE', rating:4.9, reviews:267, weight:180},
    {id:8, name:'Photocard Holder BabyTEEN Pastel', group:'SEVENTEEN', cat:'Cahol', price:114000, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/SEVENTEEN Cahol/id-11134207-7rasd-m0t0ubp0nlsw25@resize_w900_nl.webp', badge:'NEW', rating:4.7, reviews:298, weight:180},
    {id:9, name:'Photocard Holder SEVENTEEN Pastel', group:'SEVENTEEN', cat:'Cahol', price:115500, origPrice:144375, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/SEVENTEEN Cahol/id-11134207-7rasg-m0g1jq50spc79e@resize_w900_nl.webp', badge:'HOT', rating:4.8, reviews:329, weight:180},
    {id:10, name:'Photocard Holder Wonwoo Cam3bo1', group:'SEVENTEEN', cat:'Cahol', price:117000, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Wonwoo Gameboy/id-11134207-7r98z-lprdvicz0lqe8b@resize_w900_nl.webp', badge:'', rating:5, reviews:360, weight:180},
    {id:11, name:'ID Holder Acrylic Wonwoo Game Boy', group:'SEVENTEEN', cat:'Cahol', price:110500, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Wonwoo Gameboy/id-11134207-7r992-lprdvicyz75y22@resize_w900_nl.webp', badge:'SALE', rating:4.6, reviews:391, weight:180},
    {id:12, name:'Photocard Holder Wonwoo CAM3 BO1', group:'SEVENTEEN', cat:'Cahol', price:112000, origPrice:140000, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Wonwoo Gameboy/id-11134207-7r992-lx8jl6tp4c2m8c@resize_w900_nl.webp', badge:'LIMITED', rating:4.9, reviews:422, weight:180},
    {id:13, name:'Bundle Carabiner & Photocard Set', group:'SEVENTEEN', cat:'Chill Chill!', price:178500, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Carabinder/carabinder_produk.webp', badge:'SALE', rating:4.9, reviews:53, weight:380},
    {id:14, name:'Carabiner Keychain SVT Animal Catalog', group:'SEVENTEEN', cat:'Chill Chill!', price:75000, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Carabinder/carabinder_catalog.webp', badge:'NEW', rating:4.7, reviews:84, weight:130},
    {id:15, name:'Keychain Acrylic Kucing Lucu Set', group:'SEVENTEEN', cat:'Chill Chill!', price:61500, origPrice:76875, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Keychain/keychain_produk.webp', badge:'HOT', rating:4.8, reviews:115, weight:100},
    {id:16, name:'Keychain Acrylic SVT BabyTEEN Catalog', group:'SEVENTEEN', cat:'Chill Chill!', price:55000, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Keychain/keychain_catalog.webp', badge:'', rating:5, reviews:146, weight:100},
    {id:17, name:'Sticker Pack Going Seventeen Animal', group:'SEVENTEEN', cat:'Going SVT Animal', price:46500, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224o-mhovryctsdfobc@resize_w900_nl.webp', badge:'SALE', rating:4.6, reviews:177, weight:90},
    {id:18, name:'Keychain Acrylic Going Seventeen Animal', group:'SEVENTEEN', cat:'Going SVT Animal', price:58000, origPrice:72500, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224r-mhovrycqidqafc@resize_w900_nl.webp', badge:'LIMITED', rating:4.9, reviews:208, weight:100},
    {id:19, name:'Sticker Sheet SVT Animal Character', group:'SEVENTEEN', cat:'Going SVT Animal', price:49500, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224r-mhovryctqyv845@resize_w900_nl.webp', badge:'SALE', rating:4.9, reviews:239, weight:90},
    {id:20, name:'Sticker Sheet SVT Going Animal', group:'SEVENTEEN', cat:'Going SVT Animal', price:51000, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224s-mhovrycn2rrcd7@resize_w900_nl.webp', badge:'NEW', rating:4.7, reviews:270, weight:90},
    {id:21, name:'Bundle Keychain & Sticker SVT Wizard', group:'SEVENTEEN', cat:'SVT Wizard', price:182500, origPrice:228125, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0g-mdela9ib4ya446.webp', badge:'HOT', rating:4.8, reviews:301, weight:380},
    {id:22, name:'Standee Acrylic SVT Wizard Hogwarts', group:'SEVENTEEN', cat:'SVT Wizard', price:126000, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0i-mdela9ib4yduc4.webp', badge:'', rating:5, reviews:332, weight:200},
    {id:23, name:'Keychain Acrylic SVT Wizard Hogwarts', group:'SEVENTEEN', cat:'SVT Wizard', price:57500, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0k-mdela9ibakjw99.webp', badge:'SALE', rating:4.6, reviews:363, weight:100},
    {id:24, name:'Sticker Sheet SEVENTEEN The Wizard', group:'SEVENTEEN', cat:'SVT Wizard', price:49000, origPrice:61250, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0o-mdela9ibbz4c97.webp', badge:'LIMITED', rating:4.9, reviews:394, weight:90},
    {id:25, name:'Bundle Set SVT The Wizard', group:'SEVENTEEN', cat:'SVT Wizard', price:180500, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0r-mdela9ib6cuk94.webp', badge:'SALE', rating:4.9, reviews:425, weight:380},
    {id:26, name:'Sticker Sheet SVT Wizard Catalog', group:'SEVENTEEN', cat:'SVT Wizard', price:52000, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0u-mdela9iv45h0ec.webp', badge:'NEW', rating:4.7, reviews:56, weight:90},
    {id:27, name:'Keychain Acrylic Wonwoo BabyTEEN', group:'SEVENTEEN', cat:'Wonwoo Edition', price:55500, origPrice:69375, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-7ra0j-mc0hrh5mtq6j3b@resize_w900_nl.webp', badge:'HOT', rating:4.8, reviews:87, weight:100},
    {id:28, name:'Non-Package Bundle Wonwoo Birthday', group:'SEVENTEEN', cat:'Wonwoo Edition', price:177000, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztg-mfc49bp9soi171@resize_w900_nl.webp', badge:'', rating:5, reviews:118, weight:380},
    {id:29, name:'Standee Acrylic Karakter Kucing', group:'SEVENTEEN', cat:'Wonwoo Edition', price:128500, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81zth-mfc49bon1rf1b4@resize_w900_nl.webp', badge:'SALE', rating:4.6, reviews:149, weight:200},
    {id:30, name:'Keychain Acrylic Wonwoo Non-Package', group:'SEVENTEEN', cat:'Wonwoo Edition', price:60000, origPrice:75000, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztj-mfc49bomyya556.webp', badge:'LIMITED', rating:4.9, reviews:180, weight:100},
    {id:31, name:'Bundle Merchandise Ulang Tahun Wonwoo', group:'SEVENTEEN', cat:'Wonwoo Edition', price:181500, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81zto-mfc49bon0cul75.webp', badge:'SALE', rating:4.9, reviews:211, weight:380},
    {id:32, name:'Wonwoo Birthday Sticker Sheet', group:'SEVENTEEN', cat:'Wonwoo Edition', price:45000, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztq-mfc49bon35zha6.webp', badge:'NEW', rating:4.7, reviews:242, weight:90},
    {id:33, name:'Keychain Karakter Kartun Wonwoo', group:'SEVENTEEN', cat:'Wonwoo Edition', price:56500, origPrice:70625, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wj-mpa9euxgvjf04d@resize_w900_nl.webp', badge:'HOT', rating:4.8, reviews:273, weight:100},
    {id:34, name:'Bundle Pouch Keychain Sticker Wonwoo', group:'SEVENTEEN', cat:'Wonwoo Edition', price:178000, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wm-mpa9euxd8wlre9@resize_w900_nl.webp', badge:'', rating:5, reviews:304, weight:380},
    {id:35, name:'Bundle Pin Pouch Card Chibi Wonwoo', group:'SEVENTEEN', cat:'Wonwoo Edition', price:179500, origPrice:0, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wq-mpa9euxa1q17dc@resize_w900_nl.webp', badge:'SALE', rating:4.6, reviews:335, weight:380},
    {id:36, name:'Pouch Karakter Wonwoo SEVENTEEN', group:'SEVENTEEN', cat:'Wonwoo Edition', price:61000, origPrice:76250, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wt-mpa9euxgu4uk59@resize_w900_nl.webp', badge:'LIMITED', rating:4.9, reviews:366, weight:100},
  ],

  /* Bundle deals by bundle name */
  bundles: [
    {name:'BabyTEEN Starter Pack', items:'Photocard + Sticker + Mini Poster', price:155000, origPrice:205000, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81zto-mtknc524w747b3@resize_w900_nl.webp', group:'SEVENTEEN · BabyTEEN'},
    {name:'Wonwoo Edition Bundle', items:'Birthday Set + Gamer Cat Set', price:295000, origPrice:320000, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81zto-mfc49bon0cul75.webp', group:'SEVENTEEN · Wonwoo'},
    {name:'SVT Wizard Collection', items:'Album + Photocard Set + Poster', price:375000, origPrice:475000, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0o-mdela9ibbz4c97.webp', group:'SEVENTEEN · Wizard'},
  ],

  /* Commission Porto — JENIS: CHIBI & NORMAL */
  portoJenis: ['CHIBI','NORMAL'],
  porto: {
    CHIBI: [
      {jenis:'CHIBI', subcat:'Bandana Scarf', group:'NCT127', name:'Chibi Doll Kpop NCT127', img:'images/Commission-Porto/CHIBI/Bandana Scarf/NCT127/Chibi doll kpop NCT127.jpeg'},
      {jenis:'CHIBI', subcat:'Bandana Scarf', group:'NCT127', name:'Twilly & Bandana Scarf NCT127', img:'images/Commission-Porto/CHIBI/Bandana Scarf/NCT127/Twilly & bandana scarf NCT127.jpeg'},
      {jenis:'CHIBI', subcat:'Carabiner', group:'SEVENTEEN', name:'Carabiner Jeonghan', img:'images/Commission-Porto/CHIBI/Carabiner/SEVENTEEN/Carabiner_Jeonghan.jpeg'},
      {jenis:'CHIBI', subcat:'FanArt', group:'BLACKPINK', name:'BLACKPINK DEADLINE FanArt', img:'images/Commission-Porto/CHIBI/FanArt/BLACKPINK/BLACKPINK_DEADLINE.jpeg'},
      {jenis:'CHIBI', subcat:'FanArt', group:'SEVENTEEN', name:'Hoshi as Bokuto (Haikyuu)', img:'images/Commission-Porto/CHIBI/FanArt/SEVENTEEN/Hoshi_as_Bokuto_Haikyuu.jpeg'},
      {jenis:'CHIBI', subcat:'Freebies Doll', group:'NCT127', name:'Haechan Freebies Doll', img:'images/Commission-Porto/CHIBI/Freebies Doll/NCT127/Haechan_Doll.jpeg'},
      {jenis:'CHIBI', subcat:'Handfan', group:'BABYMONSTER', name:'Rami Handfan', img:'images/Commission-Porto/CHIBI/Handfan/BABYMONSTER/Rami.jpeg'},
      {jenis:'CHIBI', subcat:'Handfan', group:'NCT127', name:'Jaehyun Handfan', img:'images/Commission-Porto/CHIBI/Handfan/NCT127/Jaehyun.jpeg'},
      {jenis:'CHIBI', subcat:'Keychain', group:'BOYNEXTDOOR', name:'Taesan Keychain', img:'images/Commission-Porto/CHIBI/Keychain/BOYNEXTDOOR/Taesan.jpeg'},
      {jenis:'CHIBI', subcat:'Mini Lanyard', group:'NCT127', name:'Haechan Mini Lanyard', img:'images/Commission-Porto/CHIBI/Mini Lanyard/NCT127/Haechan.jpeg'},
      {jenis:'CHIBI', subcat:'Pin Button', group:'NCT WISH', name:'Pin Button Jaehee & Riku', img:'images/Commission-Porto/CHIBI/Pin Button/NCT WISH/Pin_Button_Jaehee_Riku.jpeg'},
      {jenis:'CHIBI', subcat:'Poster Freebies', group:'NCT127', name:'Poster Freebies NCT127', img:'images/Commission-Porto/CHIBI/Poster Freebies/NCT127/Poster Freebies.jpeg'},
      {jenis:'CHIBI', subcat:'Standee', group:'CORTIS', name:'James Standee', img:'images/Commission-Porto/CHIBI/Standee/CORTIS/James.jpeg'},
    ],
    NORMAL: [
      {jenis:'NORMAL', subcat:'Cahol', group:'WANNAONE', name:'Park Jihoon Cahol', img:'images/Commission-Porto/NORMAL/Cahol/WANNAONE/Park Jihoon.jpeg'},
      {jenis:'NORMAL', subcat:'Hand Mirror', group:'BTS', name:'BTS Arirang Hand Mirror', img:'images/Commission-Porto/NORMAL/Hand Mirror/BTS_Arirang.jpeg'},
      {jenis:'NORMAL', subcat:'ID Holder', group:'BTS', name:'BTS Arirang ID Holder', img:'images/Commission-Porto/NORMAL/ID Holder/BTS/BTS_Arirang.jpeg'},
      {jenis:'NORMAL', subcat:'Lanyard', group:'NCT127', name:'Lanyard NCT127', img:'images/Commission-Porto/NORMAL/Lanyard/NCT127/Lanyard NCT12.jpeg'},
      {jenis:'NORMAL', subcat:'Photocard Holder', group:'BTS', name:'Photocard Holder BTS Arirang', img:'images/Commission-Porto/NORMAL/Photocard Holder/BTS/Photocard_Holder_BTS_Arirang.jpeg'},
      {jenis:'NORMAL', subcat:'Pin Button', group:'SEVENTEEN', name:'Pin Button Jeonghan & Joshua', img:'images/Commission-Porto/NORMAL/Pin Button/SEVENTEEN/Pin Button_Jeonghan_Joshua.jpeg'},
      {jenis:'NORMAL', subcat:'Sticker Sheet', group:'iKON', name:'iKON Sticker Sheet', img:'images/Commission-Porto/NORMAL/Sticker Sheet/iKON/iKON.jpeg'},
      {jenis:'NORMAL', subcat:'Sticker Sheet', group:'LNGSHOT', name:'LNGSHOT Sticker Sheet', img:'images/Commission-Porto/NORMAL/Sticker Sheet/LNGSHOT/LNGSHOT.jpeg'},
    ],
  },

  /* Gallery / Roll Film — REAL TESTIMONI dari Testi/Instagram */
  gallery: [
    'images/Testi/Instagram/Screenshot 2026-10-19 161903.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 161933.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 161939.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162011.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162020.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162031.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162038.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162044.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162053.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162101.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162110.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162118.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162126.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162135.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162142.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162148.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162156.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162211.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162224.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162231.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162237.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162244.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162250.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162256.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162304.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162311.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162319.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162325.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162332.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162338.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162345.png',
    'images/Testi/Instagram/Screenshot 2026-10-19 162353.png',
  ],

  gates: [
    {gate:'G1',code:'IG',label:'INSTAGRAM',value:'@napiripu',icon:'instagram'},
    {gate:'G2',code:'WA',label:'WHATSAPP',value:'+62 812-3456-7890',icon:'message-circle'},
    {gate:'G3',code:'TK',label:'TIKTOK',value:'@napiripu',icon:'music'},
    {gate:'G4',code:'EM',label:'EMAIL',value:'hello@napiripugmail.com',icon:'mail'},
  ],

  /* Provinsi & ongkir — sederhana berdasarkan zona */
  provinces: {
    'Jabodetabek (DKI Jakarta, Bogor, Depok, Tangerang, Bekasi)': {zone:'jabodetabek', perKg:9000, eta:'1-2 hari', cities:['Jakarta Pusat','Jakarta Selatan','Jakarta Barat','Jakarta Timur','Jakarta Utara','Bogor','Depok','Tangerang','Tangerang Selatan','Bekasi']},
    'Jawa Barat': {zone:'jawa', perKg:12000, eta:'2-3 hari', cities:['Bandung','Bogor','Sukabumi','Cirebon','Bekasi','Depok','Cianjur','Garut','Tasikmalaya','Sumedang']},
    'Jawa Tengah': {zone:'jawa', perKg:14000, eta:'2-4 hari', cities:['Semarang','Solo','Magelang','Tegal','Pekalongan','Cilacap','Klaten','Salatiga','Purwokerto','Kudus']},
    'DI Yogyakarta': {zone:'jawa', perKg:14000, eta:'2-4 hari', cities:['Yogyakarta','Sleman','Bantul','Kulon Progo','Gunungkidul']},
    'Jawa Timur': {zone:'jawa', perKg:16000, eta:'3-4 hari', cities:['Surabaya','Malang','Sidoarjo','Gresik','Kediri','Madiun','Jember','Banyuwangi','Probolinggo','Pasuruan']},
    'Banten': {zone:'jawa', perKg:12000, eta:'2-3 hari', cities:['Serang','Cilegon','Tangerang','Pandeglang','Lebak']},
    'Bali': {zone:'bali-nusra', perKg:22000, eta:'3-5 hari', cities:['Denpasar','Badung','Gianyar','Tabanan','Singaraja','Karangasem']},
    'Sumatera Utara': {zone:'sumatera', perKg:25000, eta:'4-6 hari', cities:['Medan','Binjai','Pematangsiantar','Tebing Tinggi','Deli Serdang']},
    'Sumatera Barat': {zone:'sumatera', perKg:24000, eta:'4-6 hari', cities:['Padang','Bukittinggi','Payakumbuh','Pariaman','Solok']},
    'Lampung': {zone:'sumatera', perKg:20000, eta:'3-5 hari', cities:['Bandar Lampung','Metro','Liwa','Pringsewu']},
    'Sulawesi Selatan': {zone:'sulawesi', perKg:28000, eta:'5-7 hari', cities:['Makassar','Parepare','Palopo','Maros','Gowa']},
    'Kalimantan Timur': {zone:'kalimantan', perKg:32000, eta:'5-8 hari', cities:['Samarinda','Balikpapan','Bontang','Tarakan','Penajam']},
  },

  /* Ekspedisi */
  couriers: [
    {id:'jne', name:'JNE', icon:'truck', baseFee:5000},
    {id:'jnt', name:'J&T Express', icon:'truck', baseFee:4000},
    {id:'sicepat', name:'SiCepat', icon:'truck', baseFee:3500},
    {id:'anteraja', name:'AnterAja', icon:'truck', baseFee:4500},
    {id:'pos', name:'POS Indonesia', icon:'truck', baseFee:3000},
    {id:'gojek', name:'GoSend Same Day', icon:'zap', baseFee:15000},
    {id:'grab', name:'GrabExpress Same Day', icon:'zap', baseFee:15000},
    {id:'cod', name:'COD (Bayar di Tempat)', icon:'banknote', baseFee:8000},
  ],

  /* Metode pembayaran */
  payMethods: [
    {id:'bank_bca', group:'Bank Transfer', name:'BCA Virtual Account', icon:'building-2', fee:0, detail:'Transfer ke nomor Virtual Account yang akan muncul setelah pesanan dibuat. Otomatis terverifikasi 1-5 menit.'},
    {id:'bank_bni', group:'Bank Transfer', name:'BNI Virtual Account', icon:'building-2', fee:0, detail:'Transfer ke nomor VA BNI. Verifikasi otomatis 1-5 menit setelah pembayaran.'},
    {id:'bank_bri', group:'Bank Transfer', name:'BRI Virtual Account', icon:'building-2', fee:0, detail:'Transfer ke nomor VA BRI. Verifikasi otomatis 1-5 menit.'},
    {id:'bank_mandiri', group:'Bank Transfer', name:'Mandiri Virtual Account', icon:'building-2', fee:0, detail:'Transfer ke nomor VA Mandiri. Verifikasi otomatis 1-5 menit.'},
    {id:'qris', group:'QRIS', name:'QRIS (Semua E-Wallet & M-Banking)', icon:'qr-code', fee:0, detail:'Scan kode QRIS dengan GoPay, OVO, DANA, ShopeePay, atau mobile banking apapun. Bayar dalam 15 menit.'},
    {id:'ewallet_gopay', group:'E-Wallet', name:'GoPay', icon:'wallet', fee:0, detail:'Bayar langsung via GoPay. Otomatis terverifikasi instan setelah pembayaran.'},
    {id:'ewallet_ovo', group:'E-Wallet', name:'OVO', icon:'wallet', fee:0, detail:'Bayar langsung via OVO. Otomatis terverifikasi instan.'},
    {id:'ewallet_dana', group:'E-Wallet', name:'DANA', icon:'wallet', fee:0, detail:'Bayar langsung via DANA. Otomatis terverifikasi instan.'},
    {id:'ewallet_shopeepay', group:'E-Wallet', name:'ShopeePay', icon:'wallet', fee:0, detail:'Bayar langsung via ShopeePay. Otomatis terverifikasi instan.'},
    {id:'cod', group:'COD (Bayar di Tempat)', name:'Cash On Delivery (COD)', icon:'banknote', fee:8000, detail:'Bayar tunai saat kurir tiba. Tersedia untuk wilayah Jabodetabek, Bandung, Surabaya. Biaya tambahan Rp8.000.'},
    {id:'retail_alfamart', group:'Retail Outlet', name:'Alfamart', icon:'store', fee:5000, detail:'Bayar di gerai Alfamart. Kode pembayaran aktif 24 jam, batas 1x24 jam.'},
    {id:'retail_indomaret', group:'Retail Outlet', name:'Indomaret', icon:'store', fee:5000, detail:'Bayar di gerai Indomaret. Kode pembayaran aktif 24 jam, batas 1x24 jam.'},
  ],

  bgMusic:'', videoUrl:'',
};

/* ──────────────────────────────────────────────
   STATE
   ────────────────────────────────────────────── */
let cart=[], wishlist=[], activeCat='Semua', searchTerm='', annVisible=true;
let activePorto='CHIBI';
let cartStep=1;        // 1=items, 2=location, 3=payment
let selectedCourier=null, selectedPayment=null;
let shippingCost=0, shippingETA='';
let orders=[];         // localStorage-backed

const rp=n=>'Rp '+n.toLocaleString('id-ID');
const enc=s=>encodeURI(s);
const stars=r=>{let s='';const f=Math.floor(r),h=r%1>=.5;for(let i=0;i<f;i++)s+='<span class="star">★</span>';if(h)s+='<span class="star">★</span>';for(let i=0;i<5-f-(h?1:0);i++)s+='<span style="color:rgba(255,255,255,.15);font-size:.7rem">★</span>';return s};
const badgeCls=b=>({SALE:'tag-sale',NEW:'tag-new',HOT:'tag-hot',LIMITED:'tag-lim'}[b]||'');

/* ──────────────────────────────────────────────
   INIT
   ────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded',()=>{
  loadOrders();
  buildAnn(); buildTicker(); buildConveyor(); startCD();
  buildCats(); renderProducts(); buildBundles();
  buildPortoTabs(); renderPorto();
  buildFilm(); buildGates(); buildCouriers(); buildProvinces(); buildPayMethods();
  updNavPos();
  document.querySelectorAll('.kin').forEach((el,i)=>setTimeout(()=>el.classList.add('on'),200+i*280));
  lucide.createIcons();
});

/* ──────────────────────────────────────────────
   ANNOUNCEMENT
   ────────────────────────────────────────────── */
function buildAnn(){
  const colors={pk:'#FF85A1',bl:'#89CFF0',rd:'#f87171'};
  const dotColors={pk:'rgba(255,133,161,.5)',bl:'rgba(137,207,240,.5)',rd:'rgba(248,113,113,.5)'};
  const h=CFG.announcements.map(a=>`<span style="display:inline-flex;align-items:center;gap:6px;padding:0 28px;white-space:nowrap"><span style="width:5px;height:5px;border-radius:50%;flex-shrink:0;background:${dotColors[a.color]||dotColors.pk}"></span><span style="font-family:'Space Mono',monospace;font-size:11px;font-weight:700;letter-spacing:0.05em;color:${colors[a.color]||colors.pk}">${a.text}</span></span>`).join('');
  document.getElementById('ann1').innerHTML=h; document.getElementById('ann1d').innerHTML=h;
  document.body.classList.add('ann-on');
}
function dismissAnn(){annVisible=false;document.getElementById('annBar').classList.add('hide');document.body.classList.remove('ann-on');updNavPos();}
function updNavPos(){const nav=document.getElementById('mainNav'),cat=document.getElementById('catSticky');if(annVisible){nav.style.top='42px';cat.style.top='106px';}else{nav.style.top='0';cat.style.top='64px';}}

/* ──────────────────────────────────────────────
   TICKER
   ────────────────────────────────────────────── */
function buildTicker(){const h=CFG.ticker.map(t=>`<span class="whitespace-nowrap font-mono text-[11px] font-bold tracking-wider" style="color:var(--ow)">${t}</span>`).join('');document.getElementById('tk1').innerHTML=h;document.getElementById('tk2').innerHTML=h;}

/* ──────────────────────────────────────────────
   CONVEYOR (hero)
   ────────────────────────────────────────────── */
function buildConveyor(){
  const mk=(s,i)=>`<div class="flex-shrink-0 w-full rounded-xl overflow-hidden relative group" style="aspect-ratio:3/4"><img src="${enc(s)}" alt="" class="w-full h-full object-cover transition-all duration-500 group-hover:scale-110 group-hover:brightness-110" loading="lazy"><div class="absolute inset-0" style="background:linear-gradient(to top,rgba(11,25,41,.7),transparent 50%)"></div><span class="absolute bottom-3 left-3 font-mono text-[10px] font-bold tracking-widest" style="color:var(--pk)">NO.${String(i+1).padStart(2,'0')}</span></div>`;
  const c=CFG.heroPhotos.map(mk).join('');
  document.getElementById('conv1').innerHTML=c+c;
}

/* ──────────────────────────────────────────────
   COUNTDOWN
   ────────────────────────────────────────────── */
function startCD(){const tgt=new Date(CFG.dropDate).getTime();document.getElementById('cdLabel').textContent=new Date(CFG.dropDate).toLocaleString('id-ID',{dateStyle:'full',timeStyle:'short',timeZone:'Asia/Seoul'})+' KST';function up(){let d=Math.max(0,tgt-Date.now()),dd=Math.floor(d/864e5);d%=864e5;let hh=Math.floor(d/36e5);d%=36e5;let mm=Math.floor(d/6e4);d%=6e4;let ss=Math.floor(d/1e3);document.getElementById('cdWrap').innerHTML=cu(dd,'HARI')+`<span class="cd-c">:</span>`+cu(hh,'JAM')+`<span class="cd-c">:</span>`+cu(mm,'MENIT')+`<span class="cd-c">:</span>`+cu(ss,'DETIK');}function cu(v,l){return`<div class="flex flex-col items-center"><div class="px-3 sm:px-5 py-2 sm:py-3 rounded-xl" style="background:var(--nv2);border:1px solid rgba(255,255,255,.06)"><span class="cd-d">${String(v).padStart(2,'0')}</span></div><span class="cd-l">${l}</span></div>`}up();setInterval(up,1000);}

/* ──────────────────────────────────────────────
   CATEGORIES (by bundle name)
   ────────────────────────────────────────────── */
function buildCats(){document.getElementById('catBar').innerHTML=CFG.categories.map(c=>{const act=c===activeCat;return`<button onclick="setCat('${c}')" class="flex-shrink-0 px-4 py-2 rounded-lg text-xs font-semibold tracking-wider uppercase transition-all" style="${act?'background:linear-gradient(135deg,var(--bl),var(--pk));color:var(--bk);box-shadow:0 0 20px rgba(137,207,240,.15)':'background:rgba(255,255,255,.04);color:var(--ow)'}">${c}</button>`;}).join('');}
function setCat(c){activeCat=c;buildCats();renderProducts();}

/* ──────────────────────────────────────────────
   PRODUCTS GRID
   ────────────────────────────────────────────── */
function getFiltered(){let list=[...CFG.products];if(activeCat!=='Semua')list=list.filter(p=>p.cat===activeCat);if(searchTerm)list=list.filter(p=>p.name.toLowerCase().includes(searchTerm.toLowerCase())||p.group.toLowerCase().includes(searchTerm.toLowerCase()));const sort=document.getElementById('sortSel').value;if(sort==='low')list.sort((a,b)=>a.price-b.price);else if(sort==='high')list.sort((a,b)=>b.price-a.price);else if(sort==='rate')list.sort((a,b)=>b.rating-a.rating);return list;}
function renderProducts(){const list=getFiltered();document.getElementById('prodCount').textContent=`${list.length} produk ditemukan`;document.getElementById('prodGrid').innerHTML=list.length?list.map(p=>{const inW=wishlist.includes(p.id);const disc=p.origPrice?Math.round((1-p.price/p.origPrice)*100):0;return`<div class="p-card group"><div class="relative overflow-hidden rounded-t-xl" style="aspect-ratio:3/4"><img src="${enc(p.img)}" alt="${p.name}" class="p-img w-full h-full object-cover" loading="lazy">${p.badge?`<span class="tag ${badgeCls(p.badge)} absolute top-2 left-2">${p.badge}</span>`:''}${disc?`<span class="absolute top-2 right-2 text-[9px] font-bold px-2 py-1 rounded-md" style="background:rgba(251,191,36,.15);color:#fbbf24">-${disc}%</span>`:''}<button onclick="toggleWish(${p.id})" class="wh-btn ${inW?'active':''} absolute top-2 right-2 w-8 h-8 rounded-full flex items-center justify-center backdrop-blur-sm transition-all hover:scale-110" style="background:rgba(11,25,41,.6)"><svg width="16" height="16" viewBox="0 0 24 24" fill="${inW?'var(--pk)':'none'}" stroke="${inW?'var(--pk)':'var(--ow)'}" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></button><div class="p-quick absolute bottom-2 left-2 right-2"><button onclick="addToCart(${p.id})" class="w-full py-2 rounded-lg text-[11px] font-bold tracking-wider uppercase backdrop-blur-sm transition-all hover:scale-[1.02]" style="background:linear-gradient(135deg,rgba(137,207,240,.9),rgba(255,133,161,.9));color:#060d17">+ KERANJANG</button></div></div><div class="p-3 sm:p-4"><span class="text-[10px] font-bold tracking-widest uppercase" style="color:var(--bl)">${p.group} · ${p.cat}</span><h3 class="text-xs sm:text-sm font-semibold mt-1 leading-snug line-clamp-2">${p.name}</h3><div class="flex items-center gap-1 mt-1.5">${stars(p.rating)}<span class="text-[10px] ml-1" style="color:var(--ow);opacity:.5">(${p.reviews})</span></div><div class="flex items-center gap-2 mt-2"><span class="font-mono text-sm font-bold" style="color:var(--pk)">${rp(p.price)}</span>${p.origPrice?`<span class="font-mono text-[11px] line-through" style="color:var(--ow);opacity:.4">${rp(p.origPrice)}</span>`:''}</div></div></div>`;}).join(''):`<div class="col-span-full text-center py-20" style="color:var(--ow);opacity:.4"><p class="text-lg mb-2">😭</p><p class="text-sm">Produk tidak ditemukan</p></div>`;}
function filterProducts(){searchTerm=document.getElementById('searchInput').value;renderProducts();}
function sortProducts(){renderProducts();}

/* ──────────────────────────────────────────────
   WISHLIST
   ────────────────────────────────────────────── */
function toggleWish(id){const i=wishlist.indexOf(id);if(i>=0){wishlist.splice(i,1);showToast('Dihapus dari wishlist','wh');}else{wishlist.push(id);showToast('♥ Ditambahkan ke wishlist','wh');}const b=document.getElementById('wishCount');if(wishlist.length){b.style.display='flex';b.textContent=wishlist.length;}else b.style.display='none';renderProducts();}
function toggleWishPanel(){if(!wishlist.length){showToast('Wishlist masih kosong','wh');return;}showToast(`${wishlist.length} item di wishlist`,'ok');}

/* ──────────────────────────────────────────────
   CART (multi-step checkout)
   ────────────────────────────────────────────── */
function addToCart(id){const ex=cart.find(c=>c.id===id);if(ex)ex.qty++;else cart.push({id,qty:1});updCartUI();const p=CFG.products.find(x=>x.id===id);showToast(`${p.name} ditambahkan!`,'ok');}
function rmCart(id){cart=cart.filter(c=>c.id!==id);updCartUI();}
function chgQty(id,d){const ex=cart.find(c=>c.id===id);if(!ex)return;ex.qty+=d;if(ex.qty<=0)rmCart(id);else updCartUI();}

function cartSubtotal(){return cart.reduce((s,c)=>{const p=CFG.products.find(x=>x.id===c.id);return s+(p?p.price*c.qty:0);},0);}
function cartWeight(){return cart.reduce((s,c)=>{const p=CFG.products.find(x=>x.id===c.id);return s+(p?p.weight*c.qty:0);},0);}

function updCartUI(){
  const b=document.getElementById('cartCount');
  const tot=cart.reduce((s,c)=>s+c.qty,0);
  if(tot){b.style.display='flex';b.textContent=tot;}else b.style.display='none';

  // Items list
  const el=document.getElementById('cartItems');
  if(!cart.length){
    el.innerHTML=`<div class="text-center py-12" style="color:var(--ow);opacity:.4"><i data-lucide="shopping-bag" class="w-10 h-10 mx-auto mb-3" style="opacity:.3"></i><p class="text-sm">Keranjang masih kosong</p></div>`;
    lucide.createIcons();
    document.getElementById('cartTotal').textContent='Rp 0';
    document.getElementById('cartSteps').style.display='none';
    document.getElementById('cartBackBtn').style.display='none';
    return;
  }
  let sum=0;
  el.innerHTML=cart.map(c=>{const p=CFG.products.find(x=>x.id===c.id);if(!p)return'';const sub=p.price*c.qty;sum+=sub;return`<div class="flex gap-3 p-3 rounded-xl" style="background:var(--nv);border:1px solid rgba(255,255,255,.04)"><img src="${enc(p.img)}" class="w-16 h-16 rounded-lg object-cover flex-shrink-0" alt=""><div class="flex-1 min-w-0"><p class="text-xs font-semibold truncate">${p.name}</p><span class="text-[9px] font-bold tracking-widest uppercase" style="color:var(--bl)">${p.group} · ${p.cat}</span><p class="font-mono text-xs font-bold mt-1" style="color:var(--pk)">${rp(p.price)}</p><div class="flex items-center gap-2 mt-2"><button onclick="chgQty(${p.id},-1)" class="qty-btn">−</button><span class="text-xs font-mono w-6 text-center">${c.qty}</span><button onclick="chgQty(${p.id},1)" class="qty-btn">+</button></div></div><button onclick="rmCart(${p.id})" class="self-start p-1 rounded hover:bg-white/10"><i data-lucide="x" class="w-4 h-4" style="color:var(--ow);opacity:.5"></i></button></div>`;}).join('');
  updCartTotals();
  lucide.createIcons();
}

function updCartTotals(){
  const sub=cartSubtotal();
  const total=sub+shippingCost;
  document.getElementById('cartTotal').textContent=rp(total);
  const shipRow=document.getElementById('shipRow');
  if(shippingCost>0 && cartStep>=2){
    shipRow.style.display='flex';
    document.getElementById('shipRowCost').textContent=rp(shippingCost);
  } else {
    shipRow.style.display='none';
  }
}

function openCart(){
  document.getElementById('cartOverlay').classList.add('open');
  cartStep=1;
  showCartStep(1);
  updCartUI();
}
function closeCart(){document.getElementById('cartOverlay').classList.remove('open');}

function showCartStep(step){
  cartStep=step;
  // Toggle panels
  document.getElementById('cartItems').style.display = step===1?'block':'none';
  document.getElementById('cartLocation').style.display = step===2?'block':'none';
  document.getElementById('cartPayment').style.display = step===3?'block':'none';
  document.getElementById('cartSteps').style.display = (step>=2||cart.length)?'block':'none';
  document.getElementById('cartBackBtn').style.display = step>=2?'flex':'none';

  // Update step indicator
  document.querySelectorAll('#cartSteps [data-step]').forEach(d=>{
    const s=+d.dataset.step;
    const dot=d.querySelector('.step-dot');
    const lbl=d.querySelector('.step-label');
    if(s<=step){
      dot.style.background='var(--pk)';
      dot.style.color='var(--bk)';
      lbl.style.color='var(--wh)';
      lbl.style.opacity='1';
    } else {
      dot.style.background='rgba(255,255,255,.08)';
      dot.style.color='var(--ow)';
      lbl.style.color='var(--ow)';
      lbl.style.opacity='.5';
    }
  });

  // Title + button
  const titles={1:'Keranjang',2:'Lokasi & Ongkir',3:'Pembayaran'};
  const btns={1:'LANJUTKAN',2:'LANJUT KE BAYAR',3:'BAYAR SEKARANG'};
  document.getElementById('cartTitle').textContent=titles[step];
  document.getElementById('cartNextBtn').textContent=btns[step];

  // Step 2 needs courier list (built on init), step 3 needs payment list
  if(step===2){
    document.getElementById('shipWeight').textContent = cartWeight()+' g';
  }
  if(step===3){
    document.getElementById('shipRow').style.display='flex';
  }
  updCartTotals();
  lucide.createIcons();
}

function cartNext(){
  if(cartStep===1){
    if(!cart.length){showToast('Keranjang kosong!','wh');return;}
    showCartStep(2);
  } else if(cartStep===2){
    if(!document.getElementById('shipProv').value){showToast('Pilih provinsi dulu!','wh');return;}
    if(!document.getElementById('shipCity').value){showToast('Pilih kota dulu!','wh');return;}
    if(!document.getElementById('shipAddr').value.trim()){showToast('Isi alamat lengkap!','wh');return;}
    if(!selectedCourier){showToast('Pilih ekspedisi!','wh');return;}
    showCartStep(3);
  } else if(cartStep===3){
    if(!selectedPayment){showToast('Pilih metode pembayaran!','wh');return;}
    placeOrder();
  }
}

function cartBack(){
  if(cartStep>1) showCartStep(cartStep-1);
}

/* ──────────────────────────────────────────────
   PROVINCES / CITIES / SHIPPING CALC
   ────────────────────────────────────────────── */
function buildProvinces(){
  const sel=document.getElementById('shipProv');
  sel.innerHTML='<option value="">— Pilih Provinsi —</option>'+Object.keys(CFG.provinces).map(p=>`<option value="${p}">${p}</option>`).join('');
}
function onProvChange(){
  const prov=document.getElementById('shipProv').value;
  const citySel=document.getElementById('shipCity');
  if(!prov){citySel.disabled=true;citySel.innerHTML='<option value="">— Pilih Kota —</option>';return;}
  citySel.disabled=false;
  const cities=CFG.provinces[prov].cities;
  citySel.innerHTML='<option value="">— Pilih Kota —</option>'+cities.map(c=>`<option value="${c}">${c}</option>`).join('');
  selectedCourier=null;
  calcShipping();
}
function buildCouriers(){
  document.getElementById('courierList').innerHTML=CFG.couriers.map(c=>`
    <button onclick="selectCourier('${c.id}')" data-courier="${c.id}" class="courier-btn p-2.5 rounded-lg text-left transition-all" style="background:var(--nv);border:1px solid rgba(255,255,255,.06);">
      <div class="flex items-center gap-2">
        <i data-lucide="${c.icon}" class="w-3.5 h-3.5" style="color:var(--bl);"></i>
        <span class="text-[11px] font-semibold">${c.name}</span>
      </div>
    </button>`).join('');
  lucide.createIcons();
}
function selectCourier(id){
  selectedCourier=id;
  document.querySelectorAll('.courier-btn').forEach(b=>{
    if(b.dataset.courier===id){
      b.style.background='rgba(255,133,161,.12)';
      b.style.borderColor='var(--pk)';
    } else {
      b.style.background='var(--nv)';
      b.style.borderColor='rgba(255,255,255,.06)';
    }
  });
  calcShipping();
}
function calcShipping(){
  const prov=document.getElementById('shipProv').value;
  const courier=CFG.couriers.find(c=>c.id===selectedCourier);
  if(!prov||!courier){
    shippingCost=0;
    shippingETA='';
    document.getElementById('shipCost').textContent='Rp 0';
    document.getElementById('shipETA').textContent='—';
    updCartTotals();
    return;
  }
  const zone=CFG.provinces[prov];
  const weightKg=Math.max(0.1, cartWeight()/1000);
  const cost=Math.round(zone.perKg*weightKg + courier.baseFee);
  shippingCost=cost;
  shippingETA=zone.eta;
  document.getElementById('shipWeight').textContent=cartWeight()+' g ('+weightKg.toFixed(2)+' kg)';
  document.getElementById('shipCost').textContent=rp(cost);
  document.getElementById('shipETA').textContent=shippingETA+' · '+courier.name;
  updCartTotals();
}

/* Override the inline onchange to use our handler */
document.addEventListener('DOMContentLoaded',()=>{
  const provEl=document.getElementById('shipProv');
  if(provEl) provEl.onchange=onProvChange;
});

/* ──────────────────────────────────────────────
   PAYMENT METHODS
   ────────────────────────────────────────────── */
function buildPayMethods(){
  const groups={};
  CFG.payMethods.forEach(p=>{(groups[p.group]=groups[p.group]||[]).push(p);});
  let html='';
  Object.keys(groups).forEach(g=>{
    html+=`<p class="text-[9px] font-bold tracking-widest uppercase pt-2" style="color:var(--ow);opacity:.5;">${g}</p>`;
    groups[g].forEach(p=>{
      html+=`
        <button onclick="selectPayment('${p.id}')" data-pay="${p.id}" class="pay-btn w-full p-3 rounded-lg text-left transition-all flex items-center gap-3" style="background:var(--nv);border:1px solid rgba(255,255,255,.06);">
          <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background:rgba(137,207,240,.1);">
            <i data-lucide="${p.icon}" class="w-4 h-4" style="color:var(--bl);"></i>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-xs font-semibold">${p.name}</p>
            <p class="text-[10px]" style="color:var(--ow);opacity:.6;">${p.fee>0?'+'+rp(p.fee)+' fee':'Tanpa fee'}</p>
          </div>
        </button>`;
    });
  });
  document.getElementById('payMethods').innerHTML=html;
  lucide.createIcons();
}
function selectPayment(id){
  selectedPayment=id;
  const pm=CFG.payMethods.find(p=>p.id===id);
  document.querySelectorAll('.pay-btn').forEach(b=>{
    if(b.dataset.pay===id){
      b.style.background='rgba(255,133,161,.12)';
      b.style.borderColor='var(--pk)';
    } else {
      b.style.background='var(--nv)';
      b.style.borderColor='rgba(255,255,255,.06)';
    }
  });
  const detail=document.getElementById('payDetail');
  detail.style.display='block';
  detail.innerHTML=`
    <p class="text-[10px] font-bold tracking-widest uppercase mb-1" style="color:var(--bl);">${pm.group} · ${pm.name}</p>
    <p class="text-xs leading-relaxed" style="color:var(--ow);">${pm.detail}</p>
    ${pm.fee>0?`<p class="text-xs font-mono mt-2" style="color:var(--pk);">Biaya tambahan: +${rp(pm.fee)}</p>`:''}
  `;
  if(pm.fee>0) shippingCost+=pm.fee;  // add fee once
  updCartTotals();
}

/* ──────────────────────────────────────────────
   PLACE ORDER + TRACKING
   ────────────────────────────────────────────── */
function placeOrder(){
  const prov=document.getElementById('shipProv').value;
  const city=document.getElementById('shipCity').value;
  const addr=document.getElementById('shipAddr').value.trim();
  const pm=CFG.payMethods.find(p=>p.id===selectedPayment);
  const courier=CFG.couriers.find(c=>c.id===selectedCourier);
  const subtotal=cartSubtotal();
  const fee=pm.fee||0;
  const total=subtotal+shippingCost+fee;  // shippingCost already includes courier base fee

  const orderId='NPP-'+Date.now().toString().slice(-6);
  const order={
    id:orderId,
    date:new Date().toISOString(),
    items:cart.map(c=>{const p=CFG.products.find(x=>x.id===c.id);return{name:p.name,group:p.group,cat:p.cat,img:p.img,price:p.price,qty:c.qty};}),
    subtotal, shipping:shippingCost, fee, total,
    payment:pm.name, paymentGroup:pm.group,
    courier:courier.name,
    address:{prov,city,addr},
    eta:shippingETA,
    stages:[
      {key:'placed', label:'Pesanan Diterima', time:new Date().toISOString(), done:true},
      {key:'processed', label:'Sedang Diproses', time:null, done:false},
      {key:'packed', label:'Dikemas', time:null, done:false},
      {key:'shipped', label:'Dikirim', time:null, done:false},
      {key:'delivered', label:'Sampai Tujuan', time:null, done:false},
    ],
  };
  orders.unshift(order);
  saveOrders();

  // Reset cart
  cart=[]; shippingCost=0; selectedCourier=null; selectedPayment=null;
  document.getElementById('shipProv').value='';
  onProvChange();
  document.getElementById('shipAddr').value='';
  document.querySelectorAll('.courier-btn, .pay-btn').forEach(b=>{
    b.style.background='var(--nv)';
    b.style.borderColor='rgba(255,255,255,.06)';
  });
  updCartUI();
  closeCart();

  // Show success + tracking
  showToast(`Pesanan ${orderId} berhasil! 🎉`,'ok');
  setTimeout(()=>openTrackingModal(orderId),600);
}

/* ──────────────────────────────────────────────
   TRACKING (Lacak Pengiriman)
   ────────────────────────────────────────────── */
function openTrackingModal(orderId){
  document.getElementById('trackOverlay').classList.add('open');
  renderTracking(orderId);
}
function closeTrackingModal(){document.getElementById('trackOverlay').classList.remove('open');}

function renderTracking(orderId){
  const body=document.getElementById('trackBody');
  let order=null;
  if(orderId){
    order=orders.find(o=>o.id===orderId);
  } else if(orders.length){
    order=orders[0];
  }
  if(!order){
    body.innerHTML=`
      <div class="text-center py-10" style="color:var(--ow);opacity:.4;">
        <i data-lucide="package-search" class="w-10 h-10 mx-auto mb-3" style="opacity:.3;"></i>
        <p class="text-sm mb-4">${orderId?`Pesanan ${orderId} tidak ditemukan.`:'Belum ada pesanan. Checkout dulu untuk lacak statusnya!'}</p>
        <button onclick="closeTrackingModal();openCart()" class="px-4 py-2 rounded-lg text-xs font-bold tracking-wider uppercase" style="background:linear-gradient(135deg,var(--bl),var(--pk));color:var(--bk);">Buka Keranjang</button>
      </div>`;
    lucide.createIcons();
    return;
  }

  // Simulate progression based on time elapsed
  const elapsedMin=(Date.now()-new Date(order.date).getTime())/60000;
  if(elapsedMin>2 && !order.stages[1].done){order.stages[1].time=new Date(new Date(order.date).getTime()+2*60000).toISOString();order.stages[1].done=true;}
  if(elapsedMin>5 && !order.stages[2].done){order.stages[2].time=new Date(new Date(order.date).getTime()+5*60000).toISOString();order.stages[2].done=true;}
  if(elapsedMin>10 && !order.stages[3].done){order.stages[3].time=new Date(new Date(order.date).getTime()+10*60000).toISOString();order.stages[3].done=true;}
  if(elapsedMin>30 && !order.stages[4].done){order.stages[4].time=new Date(new Date(order.date).getTime()+30*60000).toISOString();order.stages[4].done=true;}
  saveOrders();

  const fmt=t=>t?new Date(t).toLocaleString('id-ID',{dateStyle:'medium',timeStyle:'short'}):'—';
  const icons=['package-check','loader','package','truck','map-pin'];

  const timelineHtml=order.stages.map((s,i)=>{
    const isLastDone=order.stages.filter(x=>x.done).pop()===s;
    return `
      <div class="brd ${s.done?'':'opacity-50'}">
        <div class="brd-l">
          <span class="font-mono text-[9px] tracking-widest mb-1" style="color:var(--ow);opacity:.5;">STEP</span>
          <span class="font-display text-xl font-700" style="color:${s.done?'var(--pk)':'var(--ow)'}">${String(i+1).padStart(2,'0')}</span>
          <span class="font-mono text-[9px] font-bold tracking-widest mt-2" style="color:${s.done?'var(--bl)':'var(--ow)'}">${s.done?'DONE':'WAIT'}</span>
        </div>
        <div class="brd-r flex items-center justify-between gap-3">
          <div>
            <p class="text-[10px] font-bold tracking-[.12em] uppercase" style="color:var(--ow);opacity:.5;">${s.label}</p>
            <p class="font-mono text-xs font-700 mt-0.5">${fmt(s.time)}</p>
          </div>
          <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background:${s.done?'rgba(255,133,161,.12)':'rgba(255,255,255,.04)'};">
            <i data-lucide="${icons[i]}" class="w-4 h-4" style="color:${s.done?'var(--pk)':'var(--ow)'};opacity:${s.done?'1':'.4'};"></i>
          </div>
        </div>
      </div>`;
  }).join('');

  body.innerHTML=`
    <div class="p-3 rounded-lg" style="background:var(--nv);border:1px solid rgba(255,133,161,.15);">
      <div class="flex items-center justify-between mb-2">
        <span class="text-[10px] font-bold tracking-widest uppercase" style="color:var(--ow);">No. Pesanan</span>
        <span class="font-mono text-sm font-bold" style="color:var(--pk);">${order.id}</span>
      </div>
      <div class="flex items-center justify-between mb-1 text-xs">
        <span style="color:var(--ow);">Tanggal</span>
        <span class="font-mono" style="color:var(--bl);">${fmt(order.date)}</span>
      </div>
      <div class="flex items-center justify-between mb-1 text-xs">
        <span style="color:var(--ow);">Ekspedisi</span>
        <span class="font-mono" style="color:var(--bl);">${order.courier}</span>
      </div>
      <div class="flex items-center justify-between mb-1 text-xs">
        <span style="color:var(--ow);">Estimasi Sampai</span>
        <span class="font-mono" style="color:var(--bl);">${order.eta||'2-3 hari'}</span>
      </div>
      <div class="flex items-center justify-between mb-1 text-xs">
        <span style="color:var(--ow);">Pembayaran</span>
        <span class="font-mono" style="color:var(--bl);">${order.payment}</span>
      </div>
      <div class="flex items-center justify-between text-xs">
        <span style="color:var(--ow);">Total</span>
        <span class="font-mono font-bold" style="color:var(--pk);">${rp(order.total)}</span>
      </div>
    </div>

    <div class="pt-2 space-y-2">
      <p class="text-[10px] font-bold tracking-widest uppercase" style="color:var(--ow);opacity:.6;">Status Pengiriman</p>
      ${timelineHtml}
    </div>

    <div class="p-3 rounded-lg" style="background:var(--nv);border:1px solid rgba(255,255,255,.05);">
      <p class="text-[10px] font-bold tracking-widest uppercase mb-2" style="color:var(--ow);opacity:.6;">Tujuan Pengiriman</p>
      <p class="text-xs leading-relaxed" style="color:var(--ow);">${order.address.addr}<br>${order.address.city}<br>${order.address.prov}</p>
    </div>

    <div class="pt-2 space-y-2">
      <p class="text-[10px] font-bold tracking-widest uppercase" style="color:var(--ow);opacity:.6;">Item Pesanan</p>
      ${order.items.map(it=>`
        <div class="flex gap-2 p-2 rounded-lg" style="background:var(--nv);border:1px solid rgba(255,255,255,.04);">
          <img src="${enc(it.img)}" class="w-10 h-10 rounded object-cover flex-shrink-0" alt="">
          <div class="flex-1 min-w-0">
            <p class="text-[11px] font-semibold truncate">${it.name}</p>
            <p class="text-[9px]" style="color:var(--ow);opacity:.6;">${it.group} · ${it.cat} · ${it.qty}x</p>
          </div>
          <span class="font-mono text-[10px] font-bold self-center" style="color:var(--pk);">${rp(it.price*it.qty)}</span>
        </div>
      `).join('')}
    </div>
  `;
  lucide.createIcons();
}

function lookupOrder(){
  const q=document.getElementById('trackInput').value.trim().toUpperCase();
  if(!q){showToast('Masukkan nomor pesanan!','wh');return;}
  const order=orders.find(o=>o.id.toUpperCase()===q);
  if(!order){showToast('Pesanan tidak ditemukan','wh');return;}
  renderTracking(order.id);
  document.getElementById('trackInput').value='';
}

/* ──────────────────────────────────────────────
   LOCALSTORAGE
   ────────────────────────────────────────────── */
function loadOrders(){
  try{
    const raw=localStorage.getItem('napiripu_orders');
    if(raw) orders=JSON.parse(raw);
  }catch(e){orders=[];}
}
function saveOrders(){
  try{localStorage.setItem('napiripu_orders',JSON.stringify(orders.slice(0,20)));}catch(e){}
}

/* ──────────────────────────────────────────────
   COMMISSION PORTO (CHIBI / NORMAL)
   ────────────────────────────────────────────── */
function buildPortoTabs(){
  document.getElementById('portoTabs').innerHTML=CFG.portoJenis.map(j=>`
    <button onclick="setPorto('${j}')" data-jenis="${j}" class="porto-tab px-5 py-2 rounded-lg text-xs font-bold tracking-wider uppercase transition-all" style="${j===activePorto?'background:linear-gradient(135deg,var(--bl),var(--pk));color:var(--bk);box-shadow:0 0 20px rgba(137,207,240,.15)':'background:rgba(255,255,255,.04);color:var(--ow)'}">${j}</button>
  `).join('');
}
function setPorto(j){activePorto=j;buildPortoTabs();renderPorto();}
function renderPorto(){
  const list=CFG.porto[activePorto]||[];
  document.getElementById('portoGrid').innerHTML=list.map((p,i)=>`
    <div class="brd">
      <div class="brd-l">
        <span class="font-mono text-[9px] tracking-widest mb-1" style="color:var(--ow);opacity:.5;">NO.</span>
        <span class="font-display text-xl font-700" style="color:var(--pk)">${String(i+1).padStart(2,'0')}</span>
        <span class="font-mono text-[9px] font-bold tracking-widest mt-2" style="color:var(--bl)">${p.jenis}</span>
      </div>
      <div class="brd-r flex items-center gap-3">
        <img src="${enc(p.img)}" class="w-14 h-14 rounded-lg object-cover flex-shrink-0" loading="lazy" alt="${p.name}">
        <div class="flex-1 min-w-0">
          <p class="text-[10px] font-bold tracking-[.12em] uppercase" style="color:var(--ow);opacity:.5;">${p.subcat}</p>
          <p class="text-xs font-semibold mt-0.5 truncate">${p.name}</p>
          <p class="text-[9px] mt-0.5" style="color:var(--bl);">${p.group}</p>
        </div>
      </div>
    </div>
  `).join('');
}

/* ──────────────────────────────────────────────
   BUNDLES
   ────────────────────────────────────────────── */
function buildBundles(){document.getElementById('bundles').innerHTML=CFG.bundles.map(b=>`<div class="relative rounded-2xl overflow-hidden group" style="background:var(--nv2);border:1px solid rgba(255,255,255,.05)"><div class="h-44 overflow-hidden"><img src="${enc(b.img)}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy" alt=""></div><div class="absolute inset-0" style="background:linear-gradient(to top,var(--nv2) 20%,transparent 60%)"></div><div class="relative p-5 -mt-10"><span class="text-[10px] font-bold tracking-widest uppercase" style="color:var(--bl)">${b.group}</span><h3 class="font-display text-lg font-700 uppercase tracking-tight mt-1">${b.name}</h3><p class="text-[11px] mt-1" style="color:var(--ow);opacity:.6">${b.items}</p><div class="flex items-center gap-3 mt-3"><span class="font-mono text-base font-bold" style="color:var(--pk)">${rp(b.price)}</span><span class="font-mono text-xs line-through" style="color:var(--ow);opacity:.4">${rp(b.origPrice)}</span><span class="tag tag-sale">HEMAT ${Math.round((1-b.price/b.origPrice)*100)}%</span></div><button onclick="addBundleToCart('${b.name.replace(/'/g,"\\'")}')" class="w-full mt-3 py-2 rounded-lg text-[11px] font-bold tracking-wider uppercase transition-all hover:scale-[1.02]" style="background:rgba(137,207,240,.12);color:var(--bl);border:1px solid rgba(137,207,240,.2);">+ TAMBAH BUNDLE</button></div></div>`).join('');}
function addBundleToCart(name){
  // Add the bundle as a pseudo product using its first item's image
  const b=CFG.bundles.find(x=>x.name===name);
  if(!b)return;
  // Use a virtual product ID range 900+ for bundles
  const virtId=900+CFG.bundles.indexOf(b);
  const ex=cart.find(c=>c.id===virtId);
  if(ex)ex.qty++;else cart.push({id:virtId,qty:1});
  // Patch products array dynamically so cart rendering works
  if(!CFG.products.find(p=>p.id===virtId)){
    CFG.products.push({id:virtId,name:b.name,group:b.group,cat:'Bundle',price:b.price,origPrice:b.origPrice,img:b.img,badge:'',rating:5,reviews:0,weight:500});
  }
  updCartUI();
  showToast(`Bundle "${b.name}" ditambahkan!`,'ok');
}

/* ──────────────────────────────────────────────
   FILMSTRIP (testimoni) — with caption + 5 stars overlay
   ────────────────────────────────────────────── */
const TESTI_QUOTES = [
  {quote:'Packing rapi banget, fast respond!', name:'Dinda', city:'Jakarta'},
  {quote:'Barang ori, sesuai foto. Worth it!', name:'Sari', city:'Bandung'},
  {quote:'Detail chibi gokil, jago banget!', name:'Rina', city:'Surabaya'},
  {quote:'Dikirim cepet, packing aman. Recommended!', name:'Ayu', city:'Yogyakarta'},
  {quote:'Lanyard lucu parah, temen pada nanya', name:'Tania', city:'Semarang'},
  {quote:'Carabiner premium, nggak gampang rusak', name:'Rizki', city:'Bekasi'},
  {quote:'Bonus poster freebies, terharu 🤍', name:'Maya', city:'Depok'},
  {quote:'Keychain NCT127 ori, hologram lengkap', name:'Putri', city:'Tangerang'},
  {quote:'Photocard holder protected banget', name:'Nadia', city:'Bogor'},
  {quote:'Sticker sheet glossy, warna vibrant', name:'Sasa', city:'Medan'},
  {quote:'Handfan BabyMonster premium quality', name:'Lia', city:'Makassar'},
  {quote:'Pelayanan ramah, dikirim super cepat', name:'Dewi', city:'Denpasar'},
  {quote:'Standee HD banget, printing tajam', name:'Rara', city:'Palembang'},
  {quote:'Mini lanyard jadi favorit harian', name:'Yuni', city:'Malang'},
  {quote:'Pin button warna sharp, nggak luntur', name:'Lala', city:'Sukabumi'},
  {quote:'Commission chibi-nya insane hasilnya', name:'Sheila', city:'Cirebon'},
  {quote:'Freebies doll Haechan lucu parah', name:'Riri', city:'Garut'},
  {quote:'COD dipakaiin, kurir sopan. Mantap!', name:'Lina', city:'Bekasi'},
  {quote:'Harga bersaing, kualitas premium', name:'Bunga', city:'Jakarta'},
  {quote:'PC BTS Arirang ori, hologram jelas', name:'Sasa', city:'Lampung'},
  {quote:'Bonus poster NCT127, surprise banget', name:'Anin', city:'Padang'},
  {quote:'Keranjang K-pop paling lengkap', name:'Tya', city:'Tegal'},
  {quote:'Packing dijamin aman, bubble wrap rapat', name:'Mega', city:'Pekalongan'},
  {quote:'Respon penjual cepet, sabar ngajarin', name:'Ratna', city:'Klaten'},
  {quote:'Lanyard NCT127 detail, bandana cantik', name:'Indah', city:'Sukabumi'},
  {quote:'Handfan Jaehyun HQ, dipake konser mantap', name:'Tyas', city:'Purwokerto'},
  {quote:'Keychain Taesan lucu, jadi koleksi', name:'Wati', city:'Jember'},
  {quote:'PC holder protektif, worth it banget', name:'Ning', city:'Tasikmalaya'},
  {quote:'Bonus pin Jaehee Riku, happy banget', name:'Lia', city:'Madiun'},
  {quote:'Sticker iKON kualitas printing tajam', name:'Yuna', city:'Surabaya'},
  {quote:'Sample commission dikirim transparan', name:'Via', city:'Salatiga'},
  {quote:'Pelayanan top, seumur hidup langganan!', name:'Yanti', city:'Cilacap'},
];

function buildFilm(){
  document.getElementById('fFr').innerHTML=CFG.gallery.map((s,i)=>{
    const t=TESTI_QUOTES[i]||TESTI_QUOTES[i%TESTI_QUOTES.length];
    const stars5='<span class="star">★</span><span class="star">★</span><span class="star">★</span><span class="star">★</span><span class="star">★</span>';
    return `<div class="f-frame mx-2">
      <img src="${enc(s)}" alt="Testimoni ${i+1}" loading="lazy">
      <div class="absolute inset-x-0 bottom-0 px-2 pt-6 pb-2 text-center" style="background:linear-gradient(to top, rgba(6,13,23,.95) 0%, rgba(6,13,23,.85) 50%, transparent 100%);">
        <div class="flex items-center justify-center gap-0.5 mb-1" style="line-height:1;">${stars5}</div>
        <p class="text-[10px] font-semibold leading-tight" style="color:#fff;">${t.quote}</p>
        <p class="text-[8px] font-mono mt-1 tracking-wider" style="color:var(--pk);">— ${t.name} · ${t.city}</p>
      </div>
      <span class="absolute top-2 right-3 font-mono text-[10px] font-bold" style="color:var(--pk);text-shadow:0 1px 4px rgba(0,0,0,.6);">${String(i+1).padStart(2,'0')}</span>
    </div>`;
  }).join('');
  const n=CFG.gallery.length*2,sh=Array.from({length:n},()=>'<div class="sprocket"></div>').join('');
  document.getElementById('spT').innerHTML=`<div class="flex gap-5 f-strip" style="animation:tkSc 40s linear infinite;width:max-content">${sh}${sh}</div>`;
  document.getElementById('spB').innerHTML=`<div class="flex gap-5 f-strip" style="animation:tkSc 40s linear infinite;width:max-content">${sh}${sh}</div>`;
  const sc=document.getElementById('fScr');
  let dn=false,sx,sl;
  sc.onmousedown=e=>{dn=true;sc.style.cursor='grabbing';sx=e.pageX-sc.offsetLeft;sl=sc.scrollLeft};
  sc.onmouseleave=()=>{dn=false;sc.style.cursor='grab'};
  sc.onmouseup=()=>{dn=false;sc.style.cursor='grab'};
  sc.onmousemove=e=>{if(!dn)return;e.preventDefault();sc.scrollLeft=sl-(e.pageX-sc.offsetLeft-sx)*1.5};
}

/* ──────────────────────────────────────────────
   GATES
   ────────────────────────────────────────────── */
function buildGates(){const icons={instagram:'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>','message-circle':'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>','music':'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>','mail':'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>'};document.getElementById('brdList').innerHTML=CFG.gates.map(g=>`<div class="brd"><div class="brd-l"><span class="font-mono text-[9px] tracking-widest mb-1" style="color:var(--ow);opacity:.5">GATE</span><span class="font-display text-xl font-700" style="color:var(--pk)">${g.gate}</span><span class="font-mono text-[9px] font-bold tracking-widest mt-2" style="color:var(--bl)">${g.code}</span></div><div class="brd-r flex items-center justify-between gap-3"><div><p class="text-[10px] font-bold tracking-[.12em] uppercase" style="color:var(--ow);opacity:.5">${g.label}</p><p class="font-mono text-sm font-700 mt-0.5">${g.value}</p></div><a href="#" class="flex-shrink-0 w-9 h-9 rounded-lg flex items-center justify-center transition-all hover:scale-110" style="background:rgba(137,207,240,.1);color:var(--bl)">${icons[g.icon]||''}</a></div></div>`).join('');}

/* ──────────────────────────────────────────────
   TOAST
   ────────────────────────────────────────────── */
function showToast(msg,type='ok'){const t=document.getElementById('toast');t.className=`toast toast-${type}`;t.innerHTML=msg;requestAnimationFrame(()=>t.classList.add('show'));setTimeout(()=>t.classList.remove('show'),2500);}
