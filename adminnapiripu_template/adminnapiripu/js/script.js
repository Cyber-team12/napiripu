/* ============================================================
   NAPIRIPU. — Admin Panel · script.js
   Data disinkronkan dengan tampilan customer:
   - 36 produk asli SEVENTEEN (folder Shopee Dijual)
   - Kategori: BabyTEEN, Cahol, Chill Chill!, Going SVT Animal,
     SVT Wizard, Wonwoo Edition
   - Harga, grup, badge, dsb. sama persis dengan customer
   Tema warna mengikuti customer (pink + blue gradient).
   ============================================================ */

/* ──────────────────────────────────────────────
   NAV PAGES
   ────────────────────────────────────────────── */
var PAGES = [
  {id:'dashboard',   icon:'layout-dashboard', label:'Dashboard'},
  {id:'produk',      icon:'package',          label:'Produk'},
  {id:'inventory',   icon:'warehouse',        label:'Inventory'},
  {id:'pesanan',     icon:'shopping-cart',    label:'Pesanan'},
  {id:'pembayaran',  icon:'credit-card',      label:'Verifikasi Bayar'},
  {id:'pengiriman',  icon:'truck',            label:'Pengiriman'},
  {id:'customer',    icon:'users',            label:'Customer'},
  {id:'promosi',     icon:'tag',              label:'Promosi'},
  {id:'notifikasi',  icon:'bell',             label:'Notifikasi'},
  {id:'analisis',    icon:'bar-chart-3',      label:'Analisis Penjualan'},
  {id:'pengaturan',  icon:'settings',         label:'Pengaturan'}
];

var currentPage = 'dashboard';

var rp = function(v) { return 'Rp ' + v.toLocaleString('id-ID'); };
var fDate = function(s) { return new Date(s).toLocaleDateString('id-ID',{day:'numeric',month:'short',year:'numeric'}); };
var fTime = function(s) { return new Date(s).toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'}); };

/* Stat card renderer — pakai aksen gradien pink/blue */
var statCard = function(label, value, color) {
  return '<div class="card" style="position:relative">'
    + '<div class="gl" style="position:absolute;top:0;left:14px;right:14px"></div>'
    + '<p class="text-[9px] font-bold tracking-wider uppercase" style="color:var(--ow)">' + label + '</p>'
    + '<p class="font-display text-xl font-700 mt-1" style="color:' + color + '">' + value + '</p>'
    + '</div>';
};

/* ──────────────────────────────────────────────
   PRODUK — sinkron dengan app.js customer (36 produk)
   Field ditambah untuk mencocokkan skema customer:
   - nm (name), gp (group), ct (cat), pr (price), og (origPrice)
   - img (path gambar asli), badge, rating, reviews, weight
   ────────────────────────────────────────────── */
var PRODUCTS = [
  {id:1,  nm:'Keychain Acrylic BabyTEEN Set',          gp:'SEVENTEEN', ct:'BabyTEEN',         pr:56500,  og:0,      sk:120, sd:81,  wt:'100g', dm:'8x5x2',     st:'active', vr:'Acrylic Set',   po:false, badge:'SALE',    rating:4.9, reviews:81,  img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztf-mtknc51xpp1g23@resize_w900_nl.webp'},
  {id:2,  nm:'Bundle Set Merchandise BabyTEEN',          gp:'SEVENTEEN', ct:'BabyTEEN',         pr:178000, og:0,      sk:45,  sd:112, wt:'380g',dm:'22x16x2',   st:'active', vr:'Bundle Set',    po:false, badge:'NEW',     rating:4.7, reviews:112, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztg-mtknc5d0vg96b6.webp'},
  {id:3,  nm:'Keychain Acrylic BabyTEEN SVT',            gp:'SEVENTEEN', ct:'BabyTEEN',         pr:59500,  og:74375,  sk:85,  sd:143, wt:'100g',dm:'8x5x2',     st:'active', vr:'Random SVT',     po:false, badge:'HOT',     rating:4.8, reviews:143, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztj-mtknc4zvi0w7e7@resize_w900_nl.webp'},
  {id:4,  nm:'Keychain Acrylic BabyTEEN Set (Sealed)',   gp:'SEVENTEEN', ct:'BabyTEEN',         pr:61000,  og:0,      sk:200, sd:174, wt:'100g',dm:'8x5x2',     st:'active', vr:'Sealed Pack',    po:false, badge:'',        rating:5.0, reviews:174, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81zto-mtknc524w747b3@resize_w900_nl.webp'},
  {id:5,  nm:'Keychain Acrylic SVT BabyTEEN Set',        gp:'SEVENTEEN', ct:'BabyTEEN',         pr:62500,  og:0,      sk:60,  sd:205, wt:'100g',dm:'8x5x2',     st:'active', vr:'Official Set',   po:false, badge:'SALE',    rating:4.6, reviews:205, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134207-81ztk-mtklk86lu4n9e2.webp'},
  {id:6,  nm:'Photocard Holder SVT Carat\'s Home',        gp:'SEVENTEEN', ct:'Cahol',            pr:111000, og:138750, sk:30,  sd:236, wt:'180g',dm:'12x9x2',    st:'active', vr:'Official',       po:false, badge:'LIMITED', rating:4.9, reviews:236, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Cahol Carat_s Home & Headliner/id-11134207-7rbk0-maibwwfi8l88eb@resize_w900_nl.webp'},
  {id:7,  nm:'Clear Photocard Holder Carat\'s Home',      gp:'SEVENTEEN', ct:'Cahol',            pr:112500, og:0,      sk:48,  sd:267, wt:'180g',dm:'12x9x2',    st:'active', vr:'Clear Holder',   po:false, badge:'SALE',    rating:4.9, reviews:267, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Cahol Carat_s Home & Headliner/id-11134207-7rbk3-maibwwf8adt795@resize_w900_nl.webp'},
  {id:8,  nm:'Photocard Holder BabyTEEN Pastel',         gp:'SEVENTEEN', ct:'Cahol',            pr:114000, og:0,      sk:52,  sd:298, wt:'180g',dm:'12x9x2',    st:'active', vr:'Pastel',         po:false, badge:'NEW',     rating:4.7, reviews:298, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/SEVENTEEN Cahol/id-11134207-7rasd-m0t0ubp0nlsw25@resize_w900_nl.webp'},
  {id:9,  nm:'Photocard Holder SEVENTEEN Pastel',         gp:'SEVENTEEN', ct:'Cahol',            pr:115500, og:144375, sk:24,  sd:329, wt:'180g',dm:'12x9x2',    st:'active', vr:'Pastel Set',     po:false, badge:'HOT',     rating:4.8, reviews:329, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/SEVENTEEN Cahol/id-11134207-7rasg-m0g1jq50spc79e@resize_w900_nl.webp'},
  {id:10, nm:'Photocard Holder Wonwoo Cam3bo1',           gp:'SEVENTEEN', ct:'Cahol',            pr:117000, og:0,      sk:18,  sd:360, wt:'180g',dm:'12x9x2',    st:'active', vr:'Cam3bo1',        po:false, badge:'',        rating:5.0, reviews:360, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Wonwoo Gameboy/id-11134207-7r98z-lprdvicz0lqe8b@resize_w900_nl.webp'},
  {id:11, nm:'ID Holder Acrylic Wonwoo Game Boy',         gp:'SEVENTEEN', ct:'Cahol',            pr:110500, og:0,      sk:22,  sd:391, wt:'180g',dm:'12x9x2',    st:'active', vr:'Game Boy',       po:false, badge:'SALE',    rating:4.6, reviews:391, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Wonwoo Gameboy/id-11134207-7r992-lprdvicyz75y22@resize_w900_nl.webp'},
  {id:12, nm:'Photocard Holder Wonwoo CAM3 BO1',          gp:'SEVENTEEN', ct:'Cahol',            pr:112000, og:140000, sk:8,   sd:422, wt:'180g',dm:'12x9x2',    st:'active', vr:'CAM3 BO1',       po:true,  badge:'LIMITED', rating:4.9, reviews:422, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Cahol/Wonwoo Gameboy/id-11134207-7r992-lx8jl6tp4c2m8c@resize_w900_nl.webp'},
  {id:13, nm:'Bundle Carabiner & Photocard Set',          gp:'SEVENTEEN', ct:'Chill Chill!',     pr:178500, og:0,      sk:30,  sd:53,  wt:'380g',dm:'22x16x2',   st:'active', vr:'Bundle',         po:false, badge:'SALE',    rating:4.9, reviews:53,  img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Carabinder/carabinder_produk.webp'},
  {id:14, nm:'Carabiner Keychain SVT Animal Catalog',     gp:'SEVENTEEN', ct:'Chill Chill!',     pr:75000,  og:0,      sk:42,  sd:84,  wt:'130g',dm:'10x6x2',    st:'active', vr:'Animal',         po:false, badge:'NEW',     rating:4.7, reviews:84,  img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Carabinder/carabinder_catalog.webp'},
  {id:15, nm:'Keychain Acrylic Kucing Lucu Set',          gp:'SEVENTEEN', ct:'Chill Chill!',     pr:61500,  og:76875,  sk:15,  sd:115, wt:'100g',dm:'8x5x2',     st:'active', vr:'Kucing Set',     po:false, badge:'HOT',     rating:4.8, reviews:115, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Keychain/keychain_produk.webp'},
  {id:16, nm:'Keychain Acrylic SVT BabyTEEN Catalog',     gp:'SEVENTEEN', ct:'Chill Chill!',     pr:55000,  og:0,      sk:0,   sd:146, wt:'100g',dm:'8x5x2',     st:'inactive',vr:'Catalog',       po:false, badge:'',        rating:5.0, reviews:146, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Chill Chill!/Keychain/keychain_catalog.webp'},
  {id:17, nm:'Sticker Pack Going Seventeen Animal',       gp:'SEVENTEEN', ct:'Going SVT Animal', pr:46500,  og:0,      sk:90,  sd:177, wt:'90g', dm:'12x8x1',    st:'active', vr:'Animal Pack',    po:false, badge:'SALE',    rating:4.6, reviews:177, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224o-mhovryctsdfobc@resize_w900_nl.webp'},
  {id:18, nm:'Keychain Acrylic Going SVT Animal',         gp:'SEVENTEEN', ct:'Going SVT Animal', pr:58000,  og:72500,  sk:12,  sd:208, wt:'100g',dm:'8x5x2',     st:'active', vr:'Going SVT',      po:false, badge:'LIMITED', rating:4.9, reviews:208, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224r-mhovrycqidqafc@resize_w900_nl.webp'},
  {id:19, nm:'Sticker Sheet SVT Animal Character',        gp:'SEVENTEEN', ct:'Going SVT Animal', pr:49500,  og:0,      sk:80,  sd:239, wt:'90g', dm:'12x8x1',    st:'active', vr:'Character',      po:false, badge:'SALE',    rating:4.9, reviews:239, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224r-mhovryctqyv845@resize_w900_nl.webp'},
  {id:20, nm:'Sticker Sheet SVT Going Animal',            gp:'SEVENTEEN', ct:'Going SVT Animal', pr:51000,  og:0,      sk:50,  sd:270, wt:'90g', dm:'12x8x1',    st:'active', vr:'Sheet',          po:false, badge:'NEW',     rating:4.7, reviews:270, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Going SEVENTEEN Animal/id-11134207-8224s-mhovrycn2rrcd7@resize_w900_nl.webp'},
  {id:21, nm:'Bundle Keychain & Sticker SVT Wizard',      gp:'SEVENTEEN', ct:'SVT Wizard',       pr:182500, og:228125, sk:20,  sd:301, wt:'380g',dm:'22x16x2',   st:'active', vr:'Wizard Bundle',  po:false, badge:'HOT',     rating:4.8, reviews:301, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0g-mdela9ib4ya446.webp'},
  {id:22, nm:'Standee Acrylic SVT Wizard Hogwarts',      gp:'SEVENTEEN', ct:'SVT Wizard',       pr:126000, og:0,      sk:25,  sd:332, wt:'200g',dm:'15x10x3',   st:'active', vr:'Hogwarts',       po:false, badge:'',        rating:5.0, reviews:332, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0i-mdela9ib4yduc4.webp'},
  {id:23, nm:'Keychain Acrylic SVT Wizard Hogwarts',      gp:'SEVENTEEN', ct:'SVT Wizard',       pr:57500,  og:0,      sk:75,  sd:363, wt:'100g',dm:'8x5x2',     st:'active', vr:'Wizard KC',      po:false, badge:'SALE',    rating:4.6, reviews:363, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0k-mdela9ibakjw99.webp'},
  {id:24, nm:'Sticker Sheet SEVENTEEN The Wizard',        gp:'SEVENTEEN', ct:'SVT Wizard',       pr:49000,  og:61250,  sk:10,  sd:394, wt:'90g', dm:'12x8x1',    st:'active', vr:'The Wizard',     po:false, badge:'LIMITED', rating:4.9, reviews:394, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0o-mdela9ibbz4c97.webp'},
  {id:25, nm:'Bundle Set SVT The Wizard',                 gp:'SEVENTEEN', ct:'SVT Wizard',       pr:180500, og:0,      sk:18,  sd:425, wt:'380g',dm:'22x16x2',   st:'active', vr:'Wizard Set',     po:false, badge:'SALE',    rating:4.9, reviews:425, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0r-mdela9ib6cuk94.webp'},
  {id:26, nm:'Sticker Sheet SVT Wizard Catalog',          gp:'SEVENTEEN', ct:'SVT Wizard',       pr:52000,  og:0,      sk:60,  sd:56,  wt:'90g', dm:'12x8x1',    st:'active', vr:'Catalog',        po:false, badge:'NEW',     rating:4.7, reviews:56,  img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0u-mdela9iv45h0ec.webp'},
  {id:27, nm:'Keychain Acrylic Wonwoo BabyTEEN',          gp:'SEVENTEEN', ct:'Wonwoo Edition',   pr:55500,  og:69375,  sk:14,  sd:87,  wt:'100g',dm:'8x5x2',     st:'active', vr:'Wonwoo KC',      po:false, badge:'HOT',     rating:4.8, reviews:87,  img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-7ra0j-mc0hrh5mtq6j3b@resize_w900_nl.webp'},
  {id:28, nm:'Non-Package Bundle Wonwoo Birthday',         gp:'SEVENTEEN', ct:'Wonwoo Edition',   pr:177000, og:0,      sk:22,  sd:118, wt:'380g',dm:'22x16x2',   st:'active', vr:'Birthday Bundle',po:false, badge:'',        rating:5.0, reviews:118, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztg-mfc49bp9soi171@resize_w900_nl.webp'},
  {id:29, nm:'Standee Acrylic Karakter Kucing',           gp:'SEVENTEEN', ct:'Wonwoo Edition',   pr:128500, og:0,      sk:28,  sd:149, wt:'200g',dm:'15x10x3',   st:'active', vr:'Kucing Standee', po:false, badge:'SALE',    rating:4.6, reviews:149, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81zth-mfc49bon1rf1b4@resize_w900_nl.webp'},
  {id:30, nm:'Keychain Acrylic Wonwoo Non-Package',       gp:'SEVENTEEN', ct:'Wonwoo Edition',   pr:60000,  og:75000,  sk:11,  sd:180, wt:'100g',dm:'8x5x2',     st:'active', vr:'Non-Package',    po:false, badge:'LIMITED', rating:4.9, reviews:180, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztj-mfc49bomyya556.webp'},
  {id:31, nm:'Bundle Merchandise Ulang Tahun Wonwoo',     gp:'SEVENTEEN', ct:'Wonwoo Edition',   pr:181500, og:0,      sk:16,  sd:211, wt:'380g',dm:'22x16x2',   st:'active', vr:'Birthday Bundle',po:false, badge:'SALE',    rating:4.9, reviews:211, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81zto-mfc49bon0cul75.webp'},
  {id:32, nm:'Wonwoo Birthday Sticker Sheet',             gp:'SEVENTEEN', ct:'Wonwoo Edition',   pr:45000,  og:0,      sk:100, sd:242, wt:'90g', dm:'12x8x1',    st:'active', vr:'Birthday',      po:false, badge:'NEW',     rating:4.7, reviews:242, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztq-mfc49bon35zha6.webp'},
  {id:33, nm:'Keychain Karakter Kartun Wonwoo',           gp:'SEVENTEEN', ct:'Wonwoo Edition',   pr:56500,  og:70625,  sk:9,   sd:273, wt:'100g',dm:'8x5x2',     st:'active', vr:'Kartun KC',      po:false, badge:'HOT',     rating:4.8, reviews:273, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wj-mpa9euxgvjf04d@resize_w900_nl.webp'},
  {id:34, nm:'Bundle Pouch Keychain Sticker Wonwoo',      gp:'SEVENTEEN', ct:'Wonwoo Edition',   pr:178000, og:0,      sk:14,  sd:304, wt:'380g',dm:'22x16x2',   st:'active', vr:'Pouch Bundle',   po:false, badge:'',        rating:5.0, reviews:304, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wm-mpa9euxd8wlre9@resize_w900_nl.webp'},
  {id:35, nm:'Bundle Pin Pouch Card Chibi Wonwoo',        gp:'SEVENTEEN', ct:'Wonwoo Edition',   pr:179500, og:0,      sk:7,   sd:335, wt:'380g',dm:'22x16x2',   st:'active', vr:'Chibi Bundle',  po:false, badge:'SALE',    rating:4.6, reviews:335, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wq-mpa9euxa1q17dc@resize_w900_nl.webp'},
  {id:36, nm:'Pouch Karakter Wonwoo SEVENTEEN',           gp:'SEVENTEEN', ct:'Wonwoo Edition',   pr:61000,  og:76250,  sk:5,   sd:366, wt:'100g',dm:'8x5x2',     st:'active', vr:'Pouch',          po:true,  badge:'LIMITED', rating:4.9, reviews:366, img:'images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wt-mpa9euxgu4uk59@resize_w900_nl.webp'}
];

/* Kategori — sama persis dengan customer */
var CATS = ['BabyTEEN','Cahol','Chill Chill!','Going SVT Animal','SVT Wizard','Wonwoo Edition'];

/* ──────────────────────────────────────────────
   ORDERS — pesanan demo pelanggan NAPIRIPU
   ────────────────────────────────────────────── */
var ORDERS = [
  {id:'NPR-A1B2C3', dt:'2026-10-15T10:30:00', cu:'Rina Aulia',    em:'rina@gmail.com',   ph:'0812-3456-7890', items:[{nm:'Keychain Acrylic BabyTEEN Set',qty:2,pr:56500},{nm:'Sticker Pack Going SVT Animal',qty:1,pr:46500}], sub:159500, shp:0,     tot:159500, pay:'BCA Virtual Account', pSt:'verified',  oSt:'delivered',  dist:2.3,  resi:'JNE-12345678',  exp:'JNE',     addr:'Jl. Sudirman No.15, Jakarta Selatan'},
  {id:'NPR-D4E5F6', dt:'2026-10-16T14:20:00', cu:'Dian Pratama',   em:'dian@outlook.com', ph:'0878-9012-3456', items:[{nm:'Bundle Keychain & Sticker SVT Wizard',qty:1,pr:182500}], sub:182500, shp:15000, tot:197500, pay:'GoPay',        pSt:'verified',  oSt:'shipped',    dist:18.5, resi:'SICE-87654321', exp:'SiCepat', addr:'Jl. Dago No.88, Bandung'},
  {id:'NPR-G7H8I9', dt:'2026-10-17T09:15:00', cu:'Mira Kpop',      em:'mira@ymail.com',   ph:'0856-7890-1234', items:[{nm:'Photocard Holder SVT Carat\'s Home',qty:1,pr:111000},{nm:'Wonwoo Birthday Sticker Sheet',qty:1,pr:45000}], sub:156000, shp:8000,  tot:164000, pay:'QRIS',          pSt:'pending',   oSt:'processing', dist:7.2,  resi:'',              exp:'',        addr:'Jl. Pahlawan No.22, Surabaya'},
  {id:'NPR-J1K2L3', dt:'2026-10-18T16:45:00', cu:'Ayu Wulandari',  em:'ayu@gmail.com',    ph:'0813-4567-8901', items:[{nm:'Bundle Set Merchandise BabyTEEN',qty:1,pr:178000}], sub:178000, shp:15000, tot:193000, pay:'DANA',         pSt:'pending',   oSt:'pending',    dist:22,   resi:'',              exp:'',        addr:'Jl. Malioboro No.5, Yogyakarta'},
  {id:'NPR-M4N5O6', dt:'2026-10-19T08:00:00', cu:'Budi Santoso',   em:'budi@gmail.com',   ph:'0896-1234-5678', items:[{nm:'Keychain Karakter Kartun Wonwoo',qty:2,pr:56500},{nm:'Sticker Sheet SVT Wizard Catalog',qty:1,pr:52000}], sub:165000, shp:0, tot:165000, pay:'BNI Virtual Account', pSt:'verified', oSt:'processing', dist:1.5, resi:'', exp:'', addr:'Jl. Thamrin No.3, Jakarta Pusat'},
  {id:'NPR-P7Q8R9', dt:'2026-10-20T11:10:00', cu:'Sasa Anjani',    em:'sasa@gmail.com',   ph:'0811-2233-4455', items:[{nm:'Bundle Pin Pouch Card Chibi Wonwoo',qty:1,pr:179500},{nm:'Photocard Holder BabyTEEN Pastel',qty:1,pr:114000}], sub:293500, shp:12000, tot:305500, pay:'ShopeePay', pSt:'verified', oSt:'shipped', dist:8.4, resi:'JNT-99887766', exp:'J&T', addr:'Jl. Dipatiukur No.12, Bandung'},
  {id:'NPR-S1T2U3', dt:'2026-10-21T19:30:00', cu:'Citra Lestari',  em:'citra@gmail.com',  ph:'0852-7788-9900', items:[{nm:'Standee Acrylic SVT Wizard Hogwarts',qty:1,pr:126000},{nm:'Wonwoo Birthday Sticker Sheet',qty:2,pr:45000}], sub:216000, shp:18000, tot:234000, pay:'COD', pSt:'pending', oSt:'pending', dist:14.1, resi:'', exp:'', addr:'Jl. Pemuda No.77, Semarang'}
];

/* ──────────────────────────────────────────────
   CUSTOMERS — pelanggan NAPIRIPU
   ────────────────────────────────────────────── */
var CUSTOMERS = [
  {id:1, nm:'Rina Aulia',    em:'rina@gmail.com',   ph:'0812-3456-7890', ord:5, tot:890000,  jn:'2025-01-15'},
  {id:2, nm:'Dian Pratama',  em:'dian@outlook.com', ph:'0878-9012-3456', ord:3, tot:565000,  jn:'2025-02-20'},
  {id:3, nm:'Mira Kpop',     em:'mira@ymail.com',   ph:'0856-7890-1234', ord:8, tot:1250000, jn:'2024-11-05'},
  {id:4, nm:'Ayu Wulandari', em:'ayu@gmail.com',    ph:'0813-4567-8901', ord:2, tot:290000,  jn:'2025-06-10'},
  {id:5, nm:'Budi Santoso',  em:'budi@gmail.com',   ph:'0896-1234-5678', ord:1, tot:91000,   jn:'2025-07-15'},
  {id:6, nm:'Sasa Anjani',   em:'sasa@gmail.com',   ph:'0811-2233-4455', ord:4, tot:612500,  jn:'2025-08-22'},
  {id:7, nm:'Citra Lestari', em:'citra@gmail.com',  ph:'0852-7788-9900', ord:2, tot:234000,  jn:'2025-09-03'}
];

/* ──────────────────────────────────────────────
   PROMOS — disesuaikan dengan promo di customer page
   ────────────────────────────────────────────── */
var PROMOS = [
  {id:1, tp:'flash_sale', nm:'Flash Sale 40% OFF',     dc:40, ac:true,  s1:'2026-10-10', s2:'2026-11-15', pr:'Semua Keychain Acrylic'},
  {id:2, tp:'coupon',     nm:'NAPIRIPU26',              dc:15, ac:true,  s1:'2026-10-01', s2:'2026-12-31', pr:'Semua Produk'},
  {id:3, tp:'free_ship',  nm:'Gratis Ongkir Min. 150K', dc:0,  ac:true,  s1:'2026-01-01', s2:'2026-12-31', pr:'Min. Rp150.000 — seluruh Indonesia'},
  {id:4, tp:'new_member', nm:'Diskon Member Baru',      dc:15, ac:false, s1:'2026-09-01', s2:'2026-09-30', pr:'Member Baru — bonus photocard'},
  {id:5, tp:'coupon',     nm:'WONWOO15',                dc:15, ac:true,  s1:'2026-10-15', s2:'2026-11-30', pr:'Wonwoo Edition — Pre-order'}
];

/* ──────────────────────────────────────────────
   NOTIFIKASI
   ────────────────────────────────────────────── */
var NOTIFS = [
  {id:1, tp:'order',    msg:'Pesanan baru NPR-S1T2U3 dari Citra Lestari',                       tm:'2026-10-21T19:30:00', rd:false},
  {id:2, tp:'payment',  msg:'Pembayaran NPR-G7H8I9 menunggu verifikasi',                         tm:'2026-10-17T09:15:00', rd:false},
  {id:3, tp:'stock',    msg:'Stok Pouch Karakter Wonwoo SEVENTEEN menipis (5 tersisa)',         tm:'2026-10-17T07:00:00', rd:false},
  {id:4, tp:'stock',    msg:'Stok Bundle Pin Pouch Card Chibi Wonwoo menipis (7 tersisa)',      tm:'2026-10-16T15:00:00', rd:true},
  {id:5, tp:'shipping', msg:'Resi JNE-12345678 diperbarui untuk NPR-A1B2C3',                    tm:'2026-10-15T18:00:00', rd:true},
  {id:6, tp:'alert',    msg:'Stok Keychain Acrylic SVT BabyTEEN Catalog habis!',                tm:'2026-10-14T10:00:00', rd:true}
];

/* ──────────────────────────────────────────────
   INVENTORY LOG
   ────────────────────────────────────────────── */
var INV_LOG = [
  {id:1, pid:1,  tp:'in',  qty:50, nt:'Restock supplier',   dt:'2026-10-10', bf:70,  af:120},
  {id:2, pid:21, tp:'in',  qty:20, nt:'Pre-order batch SVT Wizard', dt:'2026-10-09', bf:0,   af:20},
  {id:3, pid:21, tp:'out', qty:8,  nt:'Penjualan',          dt:'2026-10-12', bf:20,  af:12},
  {id:4, pid:36, tp:'in',  qty:30, nt:'Restock Wonwoo Pouch', dt:'2026-10-08', bf:0,   af:30},
  {id:5, pid:36, tp:'out', qty:25, nt:'Penjualan',          dt:'2026-10-14', bf:30,  af:5},
  {id:6, pid:16, tp:'out', qty:42, nt:'Penjualan habis',    dt:'2026-10-14', bf:42,  af:0}
];

/* ============================================================
   CORE FUNCTIONS
   ============================================================ */
function doLogin() {
  var e = document.getElementById('loginEmail').value;
  var p = document.getElementById('loginPass').value;
  if (!e || !p) { showToast('Isi email & password!', 'er'); return; }
  document.getElementById('loginScreen').style.display = 'none';
  document.getElementById('adminApp').style.display = 'block';
  buildSidebar();
  navigate('dashboard');
  lucide.createIcons();
}

function doLogout() {
  document.getElementById('adminApp').style.display = 'none';
  document.getElementById('loginScreen').style.display = 'flex';
}

function buildSidebar() {
  var html = '';
  for (var i = 0; i < PAGES.length; i++) {
    var p = PAGES[i];
    html += '<div class="nav-item ' + (p.id === currentPage ? 'act' : '') + '" onclick="navigate(\'' + p.id + '\')">';
    html += '<i data-lucide="' + p.icon + '" class="w-4 h-4" style="flex-shrink:0"></i>';
    html += '<span>' + p.label + '</span></div>';
  }
  document.getElementById('sideNav').innerHTML = html;
}

function navigate(id) {
  currentPage = id;
  buildSidebar();
  var pg = null;
  for (var i = 0; i < PAGES.length; i++) { if (PAGES[i].id === id) { pg = PAGES[i]; break; } }
  document.getElementById('pageTitle').textContent = pg ? pg.label : 'Admin';
  var c = document.getElementById('pageContent');
  var renderers = {
    dashboard: renderDashboard, produk: renderProduk, inventory: renderInventory,
    pesanan: renderPesanan, pembayaran: renderPembayaran, pengiriman: renderPengiriman,
    customer: renderCustomer, promosi: renderPromosi, notifikasi: renderNotifikasi,
    analisis: renderAnalisis, pengaturan: renderPengaturan
  };
  if (renderers[id]) { renderers[id](c); } else { c.innerHTML = '<p class="py-20 text-center" style="color:var(--ow)">Coming soon</p>'; }
  lucide.createIcons();
  if (window.innerWidth < 769) { document.getElementById('sidebar').classList.remove('mob'); }
}

function toggleSidebar() {
  var s = document.getElementById('sidebar');
  var m = document.getElementById('mainArea');
  if (window.innerWidth < 769) { s.classList.toggle('mob'); }
  else { s.classList.toggle('hide'); m.classList.toggle('full'); }
}

function showToast(msg, type) {
  var el = document.getElementById('toastEl');
  var cls = type === 'er' ? 'toast-er' : type === 'wa' ? 'toast-wa' : 'toast-ok';
  el.className = 'toast-el ' + cls;
  el.textContent = msg;
  requestAnimationFrame(function() { el.classList.add('show'); });
  setTimeout(function() { el.classList.remove('show'); }, 2500);
}

function openModal(html) {
  document.getElementById('modalBox').innerHTML = html;
  document.getElementById('modalOverlay').classList.add('open');
  lucide.createIcons();
}

function closeModal() {
  document.getElementById('modalOverlay').classList.remove('open');
}

/* ============================================================
   PAGE 1: DASHBOARD
   ============================================================ */
function renderDashboard(c) {
  var totalSales = 0;
  for (var i = 0; i < ORDERS.length; i++) totalSales += ORDERS[i].tot;
  var pending = 0;
  for (var i = 0; i < ORDERS.length; i++) if (ORDERS[i].oSt === 'pending') pending++;
  var lowStock = 0;
  for (var i = 0; i < PRODUCTS.length; i++) if (PRODUCTS[i].sk > 0 && PRODUCTS[i].sk <= 15) lowStock++;
  var sorted = PRODUCTS.slice().sort(function(a, b) { return b.sd - a.sd; });
  var top5 = sorted.slice(0, 5);

  var html = '<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">';
  html += statCard('Total Penjualan', rp(totalSales), 'var(--pk)');
  html += statCard('Total Pesanan', '' + ORDERS.length, 'var(--bl)');
  html += statCard('Pesanan Pending', '' + pending, 'var(--wa)');
  html += statCard('Stok Menipis', '' + lowStock, 'var(--rh)');
  html += '</div>';

  html += '<div class="grid lg:grid-cols-3 gap-3 mb-4">';
  html += '<div class="card lg:col-span-2"><p class="text-[10px] font-bold tracking-wider uppercase mb-3" style="color:var(--ow)">Grafik Penjualan (7 Hari)</p><canvas id="salesChart" height="170" style="width:100%"></canvas></div>';

  html += '<div class="card"><p class="text-[10px] font-bold tracking-wider uppercase mb-2" style="color:var(--ow)">Stok Menipis</p><div class="space-y-1.5">';
  var hasLow = false;
  for (var i = 0; i < PRODUCTS.length; i++) {
    if (PRODUCTS[i].sk > 0 && PRODUCTS[i].sk <= 15) {
      html += '<div class="flex justify-between text-xs"><span class="truncate flex-1 mr-2">' + PRODUCTS[i].nm + '</span><span class="bdg bdg-wa">' + PRODUCTS[i].sk + '</span></div>';
      hasLow = true;
    }
  }
  if (!hasLow) html += '<p class="text-xs" style="color:var(--ow);opacity:.4">Semua stok aman</p>';
  html += '</div></div></div>';

  html += '<div class="card"><p class="text-[10px] font-bold tracking-wider uppercase mb-2" style="color:var(--ow)">Produk Terlaris</p>';
  html += '<table class="tbl"><thead><tr><th>#</th><th>Produk</th><th>Kategori</th><th>Terjual</th><th>Pendapatan</th></tr></thead><tbody>';
  for (var i = 0; i < top5.length; i++) {
    html += '<tr><td>' + (i+1) + '</td><td class="font-semibold" style="color:var(--wh)">' + top5[i].nm + '</td><td>' + top5[i].ct + '</td><td class="font-mono">' + top5[i].sd + '</td><td class="font-mono font-bold" style="color:var(--pk)">' + rp(top5[i].pr * top5[i].sd) + '</td></tr>';
  }
  html += '</tbody></table></div>';

  c.innerHTML = html;
  setTimeout(drawChart, 80);
}

function drawChart() {
  var cv = document.getElementById('salesChart');
  if (!cv) return;
  var cx = cv.getContext('2d');
  var w = cv.parentElement.clientWidth - 36;
  cv.width = w; cv.height = 170;
  var data = [620000, 980000, 730000, 1190000, 920000, 1350000, 1680000];
  var labels = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'];
  var max = 0; for (var i=0;i<data.length;i++) if(data[i]>max) max=data[i]; max *= 1.15;
  var pL=52, pR=10, pT=10, pB=28, cw=w-pL-pR, ch=170-pT-pB;

  cx.strokeStyle='rgba(255,255,255,.06)'; cx.lineWidth=1;
  for (var i=0;i<5;i++) {
    var y=pT+ch*i/4;
    cx.beginPath(); cx.moveTo(pL,y); cx.lineTo(w-pR,y); cx.stroke();
    cx.fillStyle='rgba(255,255,255,.32)'; cx.font='8px Space Mono';
    cx.fillText(rp(max-max*i/4).replace('Rp ',''), 0, y+3);
  }

  /* gradient line */
  var grad=cx.createLinearGradient(0,0,w,0);
  grad.addColorStop(0,'#89CFF0');
  grad.addColorStop(1,'#FF85A1');

  cx.beginPath(); cx.strokeStyle=grad; cx.lineWidth=2.5; cx.lineJoin='round';
  for (var i=0;i<data.length;i++) {
    var x=pL+i*cw/(data.length-1), y=pT+ch*(1-data[i]/max);
    if(i===0) cx.moveTo(x,y); else cx.lineTo(x,y);
  }
  cx.stroke();

  for (var i=0;i<data.length;i++) {
    var x=pL+i*cw/(data.length-1), y=pT+ch*(1-data[i]/max);
    cx.beginPath(); cx.arc(x,y,3.5,0,Math.PI*2); cx.fillStyle='#FF85A1'; cx.fill();
    cx.fillStyle='rgba(255,255,255,.5)'; cx.font='8px Inter'; cx.textAlign='center'; cx.fillText(labels[i],x,170-7);
  }
}

/* ============================================================
   PAGE 2: PRODUK
   ============================================================ */
function renderProduk(c) {
  var opts = '<option value="">Semua Kategori</option>';
  for (var i=0;i<CATS.length;i++) opts += '<option>'+CATS[i]+'</option>';

  c.innerHTML = '<div class="report-toolbar">'
    + '<div class="flex items-center gap-2 flex-wrap">'
    + '<input type="text" class="inp" placeholder="Cari produk / grup..." style="max-width:230px" id="prodSearch" oninput="renderProdTable()">'
    + '<select class="inp" style="max-width:170px" id="prodCatF" onchange="renderProdTable()">'+opts+'</select>'
    + '</div>'
    + '<button class="btn-r" onclick="openProdForm()"><i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Produk</button>'
    + '</div>'
    + '<div class="card overflow-x-auto"><table class="tbl"><thead><tr><th>ID</th><th>Produk</th><th>Grup</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Terjual</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="prodTbody"></tbody></table></div>';
  renderProdTable();
}

function renderProdTable() {
  var s = (document.getElementById('prodSearch') || {}).value || '';
  var f = (document.getElementById('prodCatF') || {}).value || '';
  var list = [];
  for (var i=0;i<PRODUCTS.length;i++) {
    var p=PRODUCTS[i];
    if (s && p.nm.toLowerCase().indexOf(s.toLowerCase())<0 && p.gp.toLowerCase().indexOf(s.toLowerCase())<0 && p.ct.toLowerCase().indexOf(s.toLowerCase())<0) continue;
    if (f && p.ct!==f) continue;
    list.push(p);
  }
  var html = '';
  for (var i=0;i<list.length;i++) {
    var p=list[i];
    var skColor = p.sk===0 ? 'var(--rh)' : p.sk<=15 ? 'var(--wa)' : 'inherit';
    var stBadge = p.po ? '<span class="bdg bdg-pu">PRE-ORDER</span>' : p.st==='active' ? '<span class="bdg bdg-ok">Active</span>' : '<span class="bdg bdg-er">Inactive</span>';
    var badgeHtml = p.badge ? ' <span class="bdg bdg-pk">'+p.badge+'</span>' : '';
    html += '<tr>'
      + '<td class="font-mono">'+p.id+'</td>'
      + '<td class="font-semibold" style="color:var(--wh)">'+p.nm+badgeHtml+'</td>'
      + '<td style="color:var(--pk)">'+p.gp+'</td>'
      + '<td>'+p.ct+'</td>'
      + '<td class="font-mono">'+rp(p.pr)+(p.og?'<br><span class="text-[10px] line-through" style="color:var(--ow);opacity:.6">'+rp(p.og)+'</span>':'')+'</td>'
      + '<td class="font-mono" style="color:'+skColor+'">'+p.sk+'</td>'
      + '<td class="font-mono">'+p.sd+'</td>'
      + '<td>'+stBadge+'</td>'
      + '<td><div class="flex gap-1"><button class="btn-i" onclick="openProdForm('+p.id+')" title="Edit"><i data-lucide="pencil" class="w-3 h-3"></i></button><button class="btn-i" onclick="toggleProdSt('+p.id+')" title="Toggle"><i data-lucide="'+(p.st==='active'?'eye-off':'eye')+'" class="w-3 h-3"></i></button></div></td>'
      + '</tr>';
  }
  document.getElementById('prodTbody').innerHTML = html;
  lucide.createIcons();
}

function openProdForm(id) {
  var p = null;
  if (id) for (var i=0;i<PRODUCTS.length;i++) if(PRODUCTS[i].id===id) p=PRODUCTS[i];
  var title = p ? 'Edit Produk' : 'Tambah Produk';

  var ctOpts = '';
  for (var i=0;i<CATS.length;i++) ctOpts += '<option '+(p&&p.ct===CATS[i]?'selected':'')+'>'+CATS[i]+'</option>';

  var html = '<div class="p-5"><h3 class="font-display text-base font-700 uppercase mb-4">'+title+'</h3><div class="grid sm:grid-cols-2 gap-3">';
  html += '<div class="sm:col-span-2"><label class="lbl">Nama Produk</label><input class="inp" id="fNm" value="'+(p?p.nm:'')+'" placeholder="cth: Keychain Acrylic BabyTEEN Set"></div>';
  html += '<div><label class="lbl">Grup K-Pop</label><input class="inp" id="fGp" value="'+(p?p.gp:'SEVENTEEN')+'"></div>';
  html += '<div><label class="lbl">Kategori</label><select class="inp" id="fCt">'+ctOpts+'</select></div>';
  html += '<div><label class="lbl">Harga (Rp)</label><input type="number" class="inp" id="fPr" value="'+(p?p.pr:'')+'"></div>';
  html += '<div><label class="lbl">Harga Asli / Coret (Rp)</label><input type="number" class="inp" id="fOg" value="'+(p?p.og:0)+'"></div>';
  html += '<div><label class="lbl">Stok</label><input type="number" class="inp" id="fSk" value="'+(p?p.sk:0)+'"></div>';
  html += '<div><label class="lbl">Varian</label><input class="inp" id="fVr" value="'+(p?p.vr:'')+'"></div>';
  html += '<div><label class="lbl">Berat</label><input class="inp" id="fWt" value="'+(p?p.wt:'')+'" placeholder="cth: 100g"></div>';
  html += '<div><label class="lbl">Dimensi (cm)</label><input class="inp" id="fDm" value="'+(p?p.dm:'')+'" placeholder="cth: 8x5x2"></div>';
  html += '<div><label class="lbl">Status</label><select class="inp" id="fSt"><option value="active" '+(p&&p.st==='active'?'selected':'')+'>Active</option><option value="inactive" '+(p&&p.st==='inactive'?'selected':'')+'>Inactive</option></select></div>';
  html += '<div><label class="lbl">Pre-Order</label><select class="inp" id="fPo"><option value="0" '+(p&&!p.po?'selected':'')+'>Tidak</option><option value="1" '+(p&&p.po?'selected':'')+'>Ya</option></select></div>';
  html += '<div><label class="lbl">Badge</label><select class="inp" id="fBd"><option value="" '+(p&&!p.badge?'selected':'')+'>Tanpa Badge</option><option value="SALE" '+(p&&p.badge==='SALE'?'selected':'')+'>SALE</option><option value="NEW" '+(p&&p.badge==='NEW'?'selected':'')+'>NEW</option><option value="HOT" '+(p&&p.badge==='HOT'?'selected':'')+'>HOT</option><option value="LIMITED" '+(p&&p.badge==='LIMITED'?'selected':'')+'>LIMITED</option></select></div>';
  html += '<div class="sm:col-span-2"><label class="lbl">Path Gambar (relatif ke root)</label><input class="inp" id="fImg" value="'+(p?p.img:'')+'" placeholder="cth: images/Shopee (Dijual)/.../file.webp"></div>';
  html += '</div><div class="flex gap-2 mt-5"><button class="btn-r flex-1" onclick="saveProd('+(id||'null')+')">Simpan</button><button class="btn-g flex-1" onclick="closeModal()">Batal</button></div></div>';
  openModal(html);
}

function saveProd(id) {
  var d = {
    nm: document.getElementById('fNm').value,
    gp: document.getElementById('fGp').value,
    ct: document.getElementById('fCt').value,
    pr: +document.getElementById('fPr').value,
    og: +document.getElementById('fOg').value,
    sk: +document.getElementById('fSk').value,
    vr: document.getElementById('fVr').value,
    wt: document.getElementById('fWt').value,
    dm: document.getElementById('fDm').value,
    st: document.getElementById('fSt').value,
    po: document.getElementById('fPo').value === '1',
    badge: document.getElementById('fBd').value,
    img: document.getElementById('fImg').value
  };
  if (!d.nm || !d.pr) { showToast('Lengkapi nama & harga!', 'er'); return; }
  if (id) {
    for (var i=0;i<PRODUCTS.length;i++) if(PRODUCTS[i].id===id) Object.assign(PRODUCTS[i], d);
    showToast('Produk diperbarui!');
  } else {
    PRODUCTS.push(Object.assign({id: Date.now(), sd: 0, rating:5.0, reviews:0}, d));
    showToast('Produk ditambahkan!');
  }
  closeModal();
  renderProduk(document.getElementById('pageContent'));
}

function toggleProdSt(id) {
  for (var i=0;i<PRODUCTS.length;i++) {
    if (PRODUCTS[i].id===id) {
      PRODUCTS[i].st = PRODUCTS[i].st==='active' ? 'inactive' : 'active';
      showToast('Status: ' + PRODUCTS[i].st);
      renderProdTable();
      break;
    }
  }
}

/* ============================================================
   PAGE 3: INVENTORY
   ============================================================ */
function renderInventory(c) {
  var lowList = [];
  for (var i=0;i<PRODUCTS.length;i++) if(PRODUCTS[i].sk>0 && PRODUCTS[i].sk<=15) lowList.push(PRODUCTS[i]);
  var totalSk=0; for(var i=0;i<PRODUCTS.length;i++) totalSk+=PRODUCTS[i].sk;
  var zeroCnt=0; for(var i=0;i<PRODUCTS.length;i++) if(PRODUCTS[i].sk===0) zeroCnt++;

  var html = '<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">';
  html += statCard('Total Stok', ''+totalSk, 'var(--bl)');
  html += statCard('Stok Menipis', ''+lowList.length, 'var(--wa)');
  html += statCard('Stok Habis', ''+zeroCnt, 'var(--rh)');
  html += statCard('Total SKU', ''+PRODUCTS.length, 'var(--inf)');
  html += '</div>';

  html += '<div class="grid lg:grid-cols-2 gap-3">';
  html += '<div class="card"><p class="text-[10px] font-bold tracking-wider uppercase mb-2" style="color:var(--ow)">Stok Produk</p><div class="overflow-x-auto"><table class="tbl"><thead><tr><th>Produk</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead><tbody>';
  for (var i=0;i<PRODUCTS.length;i++) {
    var p=PRODUCTS[i];
    var skC = p.sk===0?'var(--rh)':p.sk<=15?'var(--wa)':'#4ade80';
    var skB = p.sk===0?'bdg-er':p.sk<=15?'bdg-wa':'bdg-ok';
    var skL = p.sk===0?'Habis':p.sk<=15?'Menipis':'Aman';
    html += '<tr><td class="font-semibold" style="color:var(--wh)">'+p.nm+'</td><td class="font-mono" style="color:'+skC+'">'+p.sk+'</td><td><span class="bdg '+skB+'">'+skL+'</span></td><td><button class="btn-r" style="padding:4px 9px;font-size:.65rem" onclick="openAdjStok('+p.id+')">Adjust</button></td></tr>';
  }
  html += '</tbody></table></div></div>';

  html += '<div class="card"><p class="text-[10px] font-bold tracking-wider uppercase mb-2" style="color:var(--ow)">Riwayat Perubahan</p><div class="overflow-x-auto"><table class="tbl"><thead><tr><th>Tgl</th><th>Produk</th><th>Tipe</th><th>Qty</th><th>Note</th></tr></thead><tbody>';
  for (var i=0;i<INV_LOG.length;i++) {
    var r=INV_LOG[i]; var pn='?';
    for(var j=0;j<PRODUCTS.length;j++) if(PRODUCTS[j].id===r.pid) pn=PRODUCTS[j].nm;
    html += '<tr><td>'+r.dt.slice(0,10)+'</td><td>'+pn+'</td><td><span class="bdg '+(r.tp==='in'?'bdg-ok':'bdg-er')+'">'+(r.tp==='in'?'Masuk':'Keluar')+'</span></td><td class="font-mono">'+r.qty+'</td><td>'+r.nt+'</td></tr>';
  }
  html += '</tbody></table></div></div></div>';
  c.innerHTML = html;
}

function openAdjStok(id) {
  var p = null;
  for(var i=0;i<PRODUCTS.length;i++) if(PRODUCTS[i].id===id) p=PRODUCTS[i];
  if(!p) return;
  openModal('<div class="p-5"><h3 class="font-display text-base font-700 uppercase mb-4">Adjust Stok: '+p.nm+'</h3><p class="text-xs mb-3" style="color:var(--ow)">Stok saat ini: <strong style="color:var(--wh)">'+p.sk+'</strong></p><div class="grid grid-cols-2 gap-3"><div><label class="lbl">Tipe</label><select class="inp" id="adjType"><option value="in">Stok Masuk</option><option value="out">Stok Keluar</option></select></div><div><label class="lbl">Jumlah</label><input type="number" class="inp" id="adjQty" min="1" value="1"></div><div class="col-span-2"><label class="lbl">Catatan</label><input class="inp" id="adjNote" placeholder="Alasan perubahan"></div></div><div class="flex gap-2 mt-4"><button class="btn-r flex-1" onclick="saveAdjStok('+id+')">Simpan</button><button class="btn-g flex-1" onclick="closeModal()">Batal</button></div></div>');
}

function saveAdjStok(id) {
  var tp=document.getElementById('adjType').value, qty=+document.getElementById('adjQty').value, nt=document.getElementById('adjNote').value||(tp==='in'?'Restock':'Penjualan');
  if(qty<1){showToast('Jumlah harus > 0','er');return}
  var p=null; for(var i=0;i<PRODUCTS.length;i++) if(PRODUCTS[i].id===id) p=PRODUCTS[i];
  if(!p) return;
  var bf=p.sk;
  if(tp==='out'&&qty>p.sk){showToast('Stok tidak cukup!','er');return}
  p.sk = tp==='in' ? p.sk+qty : p.sk-qty;
  INV_LOG.unshift({id:Date.now(),pid:id,tp:tp,qty:qty,nt:nt,dt:new Date().toISOString().slice(0,10),bf:bf,af:p.sk});
  closeModal(); showToast('Stok diperbarui: '+p.sk); renderInventory(document.getElementById('pageContent'));
}

/* ============================================================
   PAGE 4: PESANAN
   ============================================================ */
function renderPesanan(c) {
  c.innerHTML = '<div class="report-toolbar"><div class="flex items-center gap-2 flex-wrap"><input type="text" class="inp" placeholder="Cari pesanan / customer..." style="max-width:230px" id="ordSearch" oninput="renderOrdTable()"><select class="inp" style="max-width:160px" id="ordFilter" onchange="renderOrdTable()"><option value="">Semua Status</option><option value="pending">Pending</option><option value="processing">Processing</option><option value="shipped">Shipped</option><option value="delivered">Delivered</option></select></div></div><div class="card overflow-x-auto"><table class="tbl"><thead><tr><th>Order ID</th><th>Tanggal</th><th>Customer</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="ordTbody"></tbody></table></div>';
  renderOrdTable();
}

function renderOrdTable() {
  var s=(document.getElementById('ordSearch')||{}).value||'', f=(document.getElementById('ordFilter')||{}).value||'';
  var sm={pending:{l:'Pending',c:'bdg-wa'},processing:{l:'Processing',c:'bdg-in'},shipped:{l:'Shipped',c:'bdg-pu'},delivered:{l:'Delivered',c:'bdg-ok'}};
  var html='';
  for(var i=0;i<ORDERS.length;i++){
    var o=ORDERS[i];
    if(s&&o.id.toLowerCase().indexOf(s.toLowerCase())<0&&o.cu.toLowerCase().indexOf(s.toLowerCase())<0) continue;
    if(f&&o.oSt!==f) continue;
    var st=sm[o.oSt]||sm.pending;
    html+='<tr><td class="font-mono font-semibold" style="color:var(--pk)">'+o.id+'</td><td>'+fDate(o.dt)+'</td><td class="font-semibold" style="color:var(--wh)">'+o.cu+'</td><td class="font-mono font-bold">'+rp(o.tot)+'</td><td>'+o.pay+'</td><td><span class="bdg '+st.c+'">'+st.l+'</span></td><td><button class="btn-i" onclick="openOrdDetail(\''+o.id+'\')" title="Detail"><i data-lucide="eye" class="w-3 h-3"></i></button></td></tr>';
  }
  document.getElementById('ordTbody').innerHTML=html;
  lucide.createIcons();
}

function openOrdDetail(id) {
  var o=null; for(var i=0;i<ORDERS.length;i++) if(ORDERS[i].id===id) o=ORDERS[i];
  if(!o) return;
  var itemsHtml='';
  for(var i=0;i<o.items.length;i++) itemsHtml+='<div class="flex justify-between text-xs mb-1"><span>'+o.items[i].nm+' x'+o.items[i].qty+'</span><span class="font-mono font-bold">'+rp(o.items[i].pr*o.items[i].qty)+'</span></div>';
  openModal('<div class="p-5"><h3 class="font-display text-base font-700 uppercase mb-4">Detail Pesanan</h3><div class="grid sm:grid-cols-2 gap-3 mb-4"><div><p class="lbl">Order ID</p><p class="font-mono font-bold" style="color:var(--pk)">'+o.id+'</p></div><div><p class="lbl">Tanggal</p><p>'+fDate(o.dt)+' '+fTime(o.dt)+'</p></div><div><p class="lbl">Customer</p><p class="font-semibold">'+o.cu+'</p><p class="text-xs" style="color:var(--ow)">'+o.em+' · '+o.ph+'</p></div><div><p class="lbl">Alamat</p><p class="text-xs">'+o.addr+'</p></div></div><p class="lbl mb-2">Item</p><div class="mb-3" style="background:var(--nv);border-radius:9px;padding:11px">'+itemsHtml+'</div><div class="flex justify-between text-xs mb-1"><span style="color:var(--ow)">Subtotal</span><span class="font-mono">'+rp(o.sub)+'</span></div><div class="flex justify-between text-xs mb-1"><span style="color:var(--ow)">Ongkir ('+o.dist.toFixed(1)+' km)</span><span class="font-mono">'+(o.shp===0?'GRATIS':rp(o.shp))+'</span></div><div class="flex justify-between text-sm font-bold mt-2 pt-2" style="border-top:1px solid rgba(255,133,161,.12)"><span>Total</span><span style="color:var(--pk)">'+rp(o.tot)+'</span></div><div class="mt-4"><p class="lbl">Update Status Pesanan</p><select class="inp" id="updOSt"><option value="pending" '+(o.oSt==='pending'?'selected':'')+'>Pending</option><option value="processing" '+(o.oSt==='processing'?'selected':'')+'>Processing</option><option value="shipped" '+(o.oSt==='shipped'?'selected':'')+'>Shipped</option><option value="delivered" '+(o.oSt==='delivered'?'selected':'')+'>Delivered</option></select><button class="btn-r mt-2 w-full justify-center" onclick="updateOrdSt(\''+o.id+'\')">Update Status</button></div></div>');
}

function updateOrdSt(id) {
  for(var i=0;i<ORDERS.length;i++) if(ORDERS[i].id===id) { ORDERS[i].oSt=document.getElementById('updOSt').value; break; }
  showToast('Status diperbarui!'); closeModal(); renderPesanan(document.getElementById('pageContent'));
}

/* ============================================================
   PAGE 5: VERIFIKASI PEMBAYARAN
   ============================================================ */
function renderPembayaran(c) {
  var pn=0,vr=0,vt=0;
  for(var i=0;i<ORDERS.length;i++){if(ORDERS[i].pSt==='pending')pn++;if(ORDERS[i].pSt==='verified'){vr++;vt+=ORDERS[i].tot}}
  var html='<div class="grid grid-cols-1 lg:grid-cols-3 gap-3 mb-4">';
  html+=statCard('Menunggu Verifikasi',''+pn,'var(--wa)');
  html+=statCard('Terverifikasi',''+vr,'var(--bl)');
  html+=statCard('Total Transaksi',rp(vt),'var(--pk)');
  html+='</div><div class="card overflow-x-auto"><p class="text-[10px] font-bold tracking-wider uppercase mb-2" style="color:var(--ow)">Verifikasi Pembayaran</p><table class="tbl"><thead><tr><th>Order ID</th><th>Customer</th><th>Metode</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>';
  for(var i=0;i<ORDERS.length;i++){
    var o=ORDERS[i];
    html+='<tr><td class="font-mono font-semibold" style="color:var(--pk)">'+o.id+'</td><td class="font-semibold" style="color:var(--wh)">'+o.cu+'</td><td>'+o.pay+'</td><td class="font-mono font-bold">'+rp(o.tot)+'</td><td><span class="bdg '+(o.pSt==='verified'?'bdg-ok':'bdg-wa')+'">'+(o.pSt==='verified'?'Verified':'Pending')+'</span></td><td>'+(o.pSt==='pending'?'<button class="btn-r" style="padding:4px 10px;font-size:.65rem" onclick="verifyPay(\''+o.id+'\')">Verify</button>':'<span style="color:var(--bl)">✓</span>')+'</td></tr>';
  }
  html+='</tbody></table></div>';
  c.innerHTML=html;
}

function verifyPay(id) {
  for(var i=0;i<ORDERS.length;i++) if(ORDERS[i].id===id) ORDERS[i].pSt='verified';
  showToast('Pembayaran '+id+' verified!'); renderPembayaran(document.getElementById('pageContent'));
}

/* ============================================================
   PAGE 6: PENGIRIMAN
   ============================================================ */
function renderPengiriman(c) {
  var ready=0,shipped=0,delivered=0,unpaid=0;
  for(var i=0;i<ORDERS.length;i++){
    if(ORDERS[i].oSt==='processing'&&ORDERS[i].pSt==='verified') ready++;
    if(ORDERS[i].oSt==='shipped') shipped++;
    if(ORDERS[i].oSt==='delivered') delivered++;
    if(ORDERS[i].pSt==='pending') unpaid++;
  }

  var html='<div class="report-toolbar"><div><h3 class="report-heading">Pengiriman</h3><p class="report-subtitle">Kelola ekspedisi, no. resi, dan status pengiriman pesanan.</p></div><div class="report-actions"><button class="btn-g" onclick="exportReportCSV()"><i data-lucide="file-spreadsheet" style="width:15px;height:15px"></i> Download CSV</button><button class="btn-r" onclick="exportReportExcel()"><i data-lucide="download" style="width:15px;height:15px"></i> Download Excel</button></div></div>';
  html+='<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">';
  html+=statCard('Siap Kirim',''+ready,'var(--wa)');
  html+=statCard('Dalam Pengiriman',''+shipped,'var(--inf)');
  html+=statCard('Terkirim',''+delivered,'var(--bl)');
  html+=statCard('Belum Verifikasi',''+unpaid,'var(--rh)');
  html+='</div><div class="card overflow-x-auto"><p class="text-[10px] font-bold tracking-wider uppercase mb-2" style="color:var(--ow)">Daftar Pengiriman</p><table class="tbl"><thead><tr><th>Order ID</th><th>Customer</th><th>Jarak</th><th>Ongkir</th><th>Ekspedisi</th><th>No. Resi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>';
  for(var i=0;i<ORDERS.length;i++){
    var o=ORDERS[i];
    var stC=o.oSt==='delivered'?'bdg-ok':o.oSt==='shipped'?'bdg-pu':'bdg-wa';
    html+='<tr><td class="font-mono font-semibold" style="color:var(--pk)">'+o.id+'</td><td class="font-semibold" style="color:var(--wh)">'+o.cu+'</td><td class="font-mono">'+o.dist.toFixed(1)+' km</td><td class="font-mono">'+(o.shp===0?'GRATIS':rp(o.shp))+'</td><td>'+(o.exp||'-')+'</td><td class="font-mono" style="color:'+(o.resi?'var(--bl)':'var(--wa)')+'">'+(o.resi||'Belum ada')+'</td><td><span class="bdg '+stC+'">'+o.oSt+'</span></td><td><button class="btn-i" onclick="openShipForm(\''+o.id+'\')" title="Update"><i data-lucide="truck" class="w-3 h-3"></i></button></td></tr>';
  }
  html+='</tbody></table></div>';
  c.innerHTML=html;
}

function openShipForm(id) {
  var o=null; for(var i=0;i<ORDERS.length;i++) if(ORDERS[i].id===id) o=ORDERS[i];
  if(!o) return;
  openModal('<div class="p-5"><h3 class="font-display text-base font-700 uppercase mb-4">Update Pengiriman</h3><p class="text-xs mb-3" style="color:var(--ow)">Order: <strong style="color:var(--pk)">'+o.id+'</strong> — '+o.cu+'</p><div class="space-y-3"><div><label class="lbl">Ekspedisi</label><select class="inp" id="shipExp"><option value="">Pilih</option><option '+(o.exp==='JNE'?'selected':'')+'>JNE</option><option '+(o.exp==='SiCepat'?'selected':'')+'>SiCepat</option><option '+(o.exp==='J&T'?'selected':'')+'>J&T</option><option '+(o.exp==='AnterAja'?'selected':'')+'>AnterAja</option><option '+(o.exp==='GoSend'?'selected':'')+'>GoSend</option><option '+(o.exp==='GrabExpress'?'selected':'')+'>GrabExpress</option><option '+(o.exp==='POS Indonesia'?'selected':'')+'>POS Indonesia</option></select></div><div><label class="lbl">No. Resi</label><input class="inp" id="shipResi" value="'+(o.resi||'')+'" placeholder="Masukkan nomor resi"></div><div><label class="lbl">Status Pengiriman</label><select class="inp" id="shipSt"><option value="processing" '+(o.oSt==='processing'?'selected':'')+'>Processing</option><option value="shipped" '+(o.oSt==='shipped'?'selected':'')+'>Shipped</option><option value="delivered" '+(o.oSt==='delivered'?'selected':'')+'>Delivered</option></select></div></div><div class="flex gap-2 mt-4"><button class="btn-r flex-1" onclick="saveShip(\''+o.id+'\')">Simpan</button><button class="btn-g flex-1" onclick="closeModal()">Batal</button></div></div>');
}

function saveShip(id) {
  for(var i=0;i<ORDERS.length;i++) if(ORDERS[i].id===id){
    ORDERS[i].exp=document.getElementById('shipExp').value;
    ORDERS[i].resi=document.getElementById('shipResi').value;
    ORDERS[i].oSt=document.getElementById('shipSt').value;
  }
  closeModal(); showToast('Pengiriman diperbarui!'); renderPengiriman(document.getElementById('pageContent'));
}

/* ============================================================
   PAGE 7: CUSTOMER
   ============================================================ */
function renderCustomer(c) {
  var totRev=0; for(var i=0;i<CUSTOMERS.length;i++) totRev+=CUSTOMERS[i].tot;
  var avg= Math.round(totRev/CUSTOMERS.length);
  var html='<div class="grid grid-cols-1 lg:grid-cols-3 gap-3 mb-4">';
  html+=statCard('Total Customer',''+CUSTOMERS.length,'var(--bl)');
  html+=statCard('Total Revenue',rp(totRev),'var(--pk)');
  html+=statCard('Avg. per Customer',rp(avg),'var(--inf)');
  html+='</div><div class="card overflow-x-auto"><table class="tbl"><thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Pesanan</th><th>Total Belanja</th><th>Bergabung</th><th>Aksi</th></tr></thead><tbody>';
  for(var i=0;i<CUSTOMERS.length;i++){
    var cu=CUSTOMERS[i];
    html+='<tr><td class="font-mono">'+cu.id+'</td><td class="font-semibold" style="color:var(--wh)">'+cu.nm+'</td><td>'+cu.em+'</td><td>'+cu.ph+'</td><td class="font-mono">'+cu.ord+'</td><td class="font-mono font-bold" style="color:var(--pk)">'+rp(cu.tot)+'</td><td>'+fDate(cu.jn)+'</td><td><button class="btn-i" onclick="openCustDetail('+cu.id+')" title="Detail"><i data-lucide="eye" class="w-3 h-3"></i></button></td></tr>';
  }
  html+='</tbody></table></div>';
  c.innerHTML=html;
}

function openCustDetail(id) {
  var cu=null; for(var i=0;i<CUSTOMERS.length;i++) if(CUSTOMERS[i].id===id) cu=CUSTOMERS[i];
  if(!cu) return;
  var co=[]; for(var i=0;i<ORDERS.length;i++) if(ORDERS[i].cu===cu.nm) co.push(ORDERS[i]);
  var ordersHtml='';
  for(var i=0;i<co.length;i++) ordersHtml+='<div style="background:var(--nv);border-radius:9px;padding:9px" class="flex justify-between items-center mb-1"><div><p class="font-mono text-xs font-bold" style="color:var(--pk)">'+co[i].id+'</p><p class="text-[10px]" style="color:var(--ow)">'+fDate(co[i].dt)+'</p></div><p class="font-mono text-xs font-bold">'+rp(co[i].tot)+'</p></div>';
  openModal('<div class="p-5"><h3 class="font-display text-base font-700 uppercase mb-4">Detail Customer</h3><div class="grid sm:grid-cols-2 gap-3 mb-4"><div><p class="lbl">Nama</p><p class="font-semibold">'+cu.nm+'</p></div><div><p class="lbl">Email</p><p>'+cu.em+'</p></div><div><p class="lbl">Telepon</p><p>'+cu.ph+'</p></div><div><p class="lbl">Bergabung</p><p>'+fDate(cu.jn)+'</p></div></div><p class="lbl mb-2">Riwayat Pesanan ('+co.length+')</p>'+(ordersHtml||'<p class="text-xs" style="color:var(--ow);opacity:.4">Belum ada pesanan</p>')+'</div>');
}

/* ============================================================
   PAGE 8: PROMOSI
   ============================================================ */
function renderPromosi(c) {
  var html='<div class="report-toolbar"><p class="text-xs" style="color:var(--ow)">'+PROMOS.length+' promosi aktif</p><button class="btn-r" onclick="openPromoForm()"><i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Promosi</button></div><div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">';
  for(var i=0;i<PROMOS.length;i++){
    var p=PROMOS[i];
    html+='<div class="card"><div class="flex items-start justify-between mb-2"><span class="bdg '+(p.ac?'bdg-ok':'bdg-er')+'">'+(p.ac?'Active':'Inactive')+'</span><div class="flex gap-1"><button class="btn-i" onclick="togglePromo('+p.id+')" style="width:24px;height:24px"><i data-lucide="'+(p.ac?'pause':'play')+'" class="w-3 h-3"></i></button></div></div><p class="font-semibold text-sm" style="color:var(--wh)">'+p.nm+'</p><p class="text-[10px] mt-1" style="color:var(--pk)">'+p.tp.replace(/\_/g,' ').toUpperCase()+(p.dc?' — '+p.dc+'% off':'')+'</p><p class="text-[10px] mt-1" style="color:var(--ow);opacity:.6">'+p.s1+' → '+p.s2+'</p><p class="text-[10px]" style="color:var(--ow)">'+p.pr+'</p></div>';
  }
  html+='</div>';
  c.innerHTML=html;
}

function togglePromo(id) {
  for(var i=0;i<PROMOS.length;i++) if(PROMOS[i].id===id) { PROMOS[i].ac=!PROMOS[i].ac; break; }
  showToast('Promosi diupdate!'); renderPromosi(document.getElementById('pageContent'));
}

function openPromoForm() {
  openModal('<div class="p-5"><h3 class="font-display text-base font-700 uppercase mb-4">Tambah Promosi</h3><div class="space-y-3"><div><label class="lbl">Nama Promosi</label><input class="inp" id="pNm" placeholder="cth: Flash Sale 40% OFF"></div><div><label class="lbl">Tipe</label><select class="inp" id="pTp"><option value="flash_sale">Flash Sale</option><option value="coupon">Kupon</option><option value="free_ship">Gratis Ongkir</option><option value="new_member">Member Baru</option></select></div><div><label class="lbl">% Diskon</label><input type="number" class="inp" id="pDc" value="0" min="0" max="100"></div><div class="grid grid-cols-2 gap-2"><div><label class="lbl">Mulai</label><input type="date" class="inp" id="pS1"></div><div><label class="lbl">Berakhir</label><input type="date" class="inp" id="pS2"></div></div><div><label class="lbl">Produk / Scope</label><input class="inp" id="pPr" placeholder="Semua Produk"></div></div><div class="flex gap-2 mt-4"><button class="btn-r flex-1" onclick="savePromo()">Simpan</button><button class="btn-g flex-1" onclick="closeModal()">Batal</button></div></div>');
}

function savePromo() {
  var nm=document.getElementById('pNm').value;
  if(!nm){showToast('Isi nama!','er');return}
  PROMOS.push({id:Date.now(),tp:document.getElementById('pTp').value,nm:nm,dc:+document.getElementById('pDc').value,ac:true,s1:document.getElementById('pS1').value||'2026-01-01',s2:document.getElementById('pS2').value||'2026-12-31',pr:document.getElementById('pPr').value||'Semua Produk'});
  closeModal(); showToast('Promosi ditambahkan!'); renderPromosi(document.getElementById('pageContent'));
}

/* ============================================================
   PAGE 9: NOTIFIKASI
   ============================================================ */
function renderNotifikasi(c) {
  var ur=0; for(var i=0;i<NOTIFS.length;i++) if(!NOTIFS[i].rd) ur++;
  var icons={order:'shopping-cart',payment:'credit-card',stock:'package',shipping:'truck',alert:'alert-circle'};
  var html='<div class="report-toolbar"><p class="text-xs" style="color:var(--ow)">'+ur+' belum dibaca</p><button class="btn-g" onclick="markAllRead()"><i data-lucide="check-check" class="w-3.5 h-3.5"></i> Tandai Semua Dibaca</button></div><div class="space-y-2">';
  for(var i=0;i<NOTIFS.length;i++){
    var n=NOTIFS[i];
    html+='<div class="card flex gap-3 items-start '+(n.rd?'opacity-50':'')+'"><div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background:linear-gradient(135deg, rgba(137,207,240,.14), rgba(255,133,161,.14))"><i data-lucide="'+(icons[n.tp]||'bell')+'" class="w-4 h-4" style="color:var(--pk)"></i></div><div class="flex-1"><p class="text-xs font-semibold" style="color:var(--wh)">'+n.msg+'</p><p class="text-[10px] mt-0.5" style="color:var(--ow)">'+fDate(n.tm)+' '+fTime(n.tm)+'</p></div>'+(n.rd?'':'<span class="bdg bdg-pk" style="flex-shrink:0">Baru</span>')+'</div>';
  }
  html+='</div>';
  c.innerHTML=html;
}

function markAllRead() {
  for(var i=0;i<NOTIFS.length;i++) NOTIFS[i].rd=true;
  showToast('Semua dibaca');
  var nd=document.getElementById('notifDot'); if(nd) nd.style.display='none';
  renderNotifikasi(document.getElementById('pageContent'));
}

/* ============================================================
   PAGE 10: ANALISIS PENJUALAN
   ============================================================ */
function renderAnalisis(c) {
  var tr=0; for(var i=0;i<ORDERS.length;i++) tr+=ORDERS[i].tot;
  var tt=ORDERS.length;
  var totSd=0; for(var i=0;i<PRODUCTS.length;i++) totSd+=PRODUCTS[i].sd;

  var byG={}, byC={};
  for(var i=0;i<PRODUCTS.length;i++){byG[PRODUCTS[i].gp]=(byG[PRODUCTS[i].gp]||0)+PRODUCTS[i].sd*PRODUCTS[i].pr; byC[PRODUCTS[i].ct]=(byC[PRODUCTS[i].ct]||0)+PRODUCTS[i].sd*PRODUCTS[i].pr}
  var gE=Object.entries(byG).sort(function(a,b){return b[1]-a[1]});
  var cE=Object.entries(byC).sort(function(a,b){return b[1]-a[1]});

  var html='<div class="report-toolbar"><div><h3 class="report-heading">Analisis Penjualan</h3><p class="report-subtitle">Pantau performa penjualan dan unduh laporan transaksi.</p></div><div class="report-actions"><button class="btn-g" onclick="exportReportCSV()"><i data-lucide="file-spreadsheet" style="width:15px;height:15px"></i> Download CSV</button><button class="btn-r" onclick="exportReportExcel()"><i data-lucide="download" style="width:15px;height:15px"></i> Download Excel</button></div></div>';

  html+='<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">';
  html+=statCard('Pendapatan Total',rp(tr),'var(--pk)');
  html+=statCard('Transaksi',''+tt,'var(--bl)');
  html+=statCard('Avg. Transaksi',rp(tt?Math.round(tr/tt):0),'var(--inf)');
  html+=statCard('Produk Terjual',''+totSd,'var(--ok)');
  html+='</div>';

  html+='<div class="grid lg:grid-cols-2 gap-3 mb-4"><div class="card"><p class="text-[10px] font-bold tracking-wider uppercase mb-3" style="color:var(--ow)">By Grup K-Pop</p><canvas id="chartGroup" height="150" style="width:100%"></canvas></div><div class="card"><p class="text-[10px] font-bold tracking-wider uppercase mb-3" style="color:var(--ow)">By Kategori</p><canvas id="chartCat" height="150" style="width:100%"></canvas></div></div>';

  html+='<div class="grid lg:grid-cols-2 gap-4 performance-grid"><div class="card performance-card"><p class="section-kicker" style="color:var(--ow)">Performa Grup K-Pop</p>';
  for(var i=0;i<gE.length;i++){var pct=Math.round(gE[i][1]/tr*100);
    html+='<div class="performance-row"><span class="performance-name">'+gE[i][0]+'</span><div class="performance-track"><div class="performance-fill group-fill" style="width:'+pct+'%"></div></div><span class="performance-value">'+rp(gE[i][1])+'</span></div>';}
  html+='</div><div class="card performance-card"><p class="section-kicker" style="color:var(--ow)">Performa Kategori</p>';
  for(var i=0;i<cE.length;i++){var pct=Math.round(cE[i][1]/tr*100);
    html+='<div class="performance-row"><span class="performance-name">'+cE[i][0]+'</span><div class="performance-track"><div class="performance-fill category-fill" style="width:'+pct+'%"></div></div><span class="performance-value">'+rp(cE[i][1])+'</span></div>';}
  html+='</div></div>';
  c.innerHTML=html;
  setTimeout(function(){drawBarChart('chartGroup',gE,'#FF85A1');drawBarChart('chartCat',cE,'#89CFF0');},80);
}

/* ============================================================
   REPORT EXPORT
   ============================================================ */
function buildReportRows() {
  var rows = [['LAPORAN PENJUALAN NAPIRIPU'], ['Dibuat pada', new Date().toLocaleString('id-ID')], [], ['RINGKASAN'], ['Metrik','Nilai']];
  var revenue = 0, units = 0;
  for (var i=0;i<ORDERS.length;i++) revenue += Number(ORDERS[i].tot || 0);
  for (var j=0;j<PRODUCTS.length;j++) units += Number(PRODUCTS[j].sd || 0);
  rows.push(['Pendapatan total',revenue],['Jumlah transaksi',ORDERS.length],['Rata-rata transaksi',ORDERS.length?Math.round(revenue/ORDERS.length):0],['Produk terjual',units],[]);
  rows.push(['DAFTAR TRANSAKSI'],['ID Pesanan','Tanggal','Customer','Email','Metode Pembayaran','Status Pembayaran','Status Pesanan','Subtotal','Ongkir','Total']);
  for (var k=0;k<ORDERS.length;k++) { var o=ORDERS[k]; rows.push([o.id,o.dt,o.cu,o.em,o.pay,o.pSt,o.oSt,o.sub,o.shp,o.tot]); }
  rows.push([],['DAFTAR PRODUK'],['ID','Nama Produk','Grup K-Pop','Kategori','Harga','Harga Asli','Stok','Terjual','Status']);
  for (var p=0;p<PRODUCTS.length;p++) { var pr=PRODUCTS[p]; rows.push([pr.id,pr.nm,pr.gp,pr.ct,pr.pr,pr.og,pr.sk,pr.sd,pr.st]); }
  var byGroup={}, byCategory={};
  for (var q=0;q<PRODUCTS.length;q++) { var x=PRODUCTS[q], val=Number(x.sd||0)*Number(x.pr||0); byGroup[x.gp]=(byGroup[x.gp]||0)+val; byCategory[x.ct]=(byCategory[x.ct]||0)+val; }
  rows.push([],['PERFORMA GRUP K-POP'],['Grup','Estimasi Nilai Penjualan']);
  Object.entries(byGroup).sort(function(a,b){return b[1]-a[1]}).forEach(function(e){rows.push(e)});
  rows.push([],['PERFORMA KATEGORI'],['Kategori','Estimasi Nilai Penjualan']);
  Object.entries(byCategory).sort(function(a,b){return b[1]-a[1]}).forEach(function(e){rows.push(e)});
  return rows;
}
function downloadReportFile(content, mime, filename) {
  var blob = new Blob(['\\ufeff', content], {type:mime});
  var url = URL.createObjectURL(blob), a = document.createElement('a');
  a.href=url; a.download=filename; document.body.appendChild(a); a.click(); a.remove();
  setTimeout(function(){URL.revokeObjectURL(url)},1000);
}
function exportReportCSV() {
  var rows=buildReportRows();
  var csv=rows.map(function(row){return row.map(function(cell){var v=String(cell==null?'':cell);return '"'+v.replace(/"/g,'""')+'"'}).join(',')}).join('\\r\\n');
  downloadReportFile(csv,'text/csv;charset=utf-8;','NAPIRIPU_Laporan_Penjualan.csv');
  showToast('Laporan CSV berhasil diunduh!');
}
function exportReportExcel() {
  var rows=buildReportRows();
  var table='<html><head><meta charset="UTF-8"></head><body><table border="1">'+rows.map(function(row){return '<tr>'+row.map(function(cell){var value=String(cell==null?'':cell).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');return '<td>'+value+'</td>'}).join('')+'</tr>'}).join('')+'</table></body></html>';
  downloadReportFile(table,'application/vnd.ms-excel;charset=utf-8;','NAPIRIPU_Laporan_Penjualan.xls');
  showToast('Laporan Excel berhasil diunduh!');
}

function drawBarChart(id,data,color) {
  var cv=document.getElementById(id); if(!cv||!data.length) return;
  var cx=cv.getContext('2d'), w=cv.parentElement.clientWidth-36;
  cv.width=w; cv.height=150;
  var mx=0; for(var i=0;i<data.length;i++) if(data[i][1]>mx) mx=data[i][1]; mx*=1.15;
  var pL=10,pB=22,pT=10,cw=w-pL*2,ch=150-pT-pB;
  var bw=Math.min(30, cw/data.length-6);
  for(var i=0;i<data.length;i++){
    var x=pL+i*(cw/data.length)+(cw/data.length-bw)/2;
    var h=ch*data[i][1]/mx, y=pT+ch-h;
    cx.fillStyle=color; cx.beginPath();
    cx.moveTo(x,y+3); cx.lineTo(x,y); cx.lineTo(x+bw,y); cx.lineTo(x+bw,y+3);
    cx.quadraticCurveTo(x+bw,y+6,x+bw-3,y+6); cx.lineTo(x+3,y+6);
    cx.quadraticCurveTo(x,y+6,x,y+3); cx.fill();
    cx.fillStyle='rgba(255,255,255,.45)'; cx.font='8px Inter'; cx.textAlign='center';
    cx.fillText(data[i][0].slice(0,12), x+bw/2, 150-6);
  }
}

/* ============================================================
   PAGE 11: PENGATURAN
   ============================================================ */
function renderPengaturan(c) {
  c.innerHTML='<div class="grid lg:grid-cols-2 gap-4">'
    /* Toko */
    +'<div class="card"><p class="text-[10px] font-bold tracking-wider uppercase mb-3" style="color:var(--ow)">Informasi Toko</p><div class="space-y-3"><div><label class="lbl">Nama Toko</label><input class="inp" value="NAPIRIPU."></div><div><label class="lbl">Email</label><input class="inp" value="admin@napiripu.kr"></div><div><label class="lbl">Telepon</label><input class="inp" value="+62 812-3456-7890"></div><div><label class="lbl">Bahasa</label><select class="inp"><option>Indonesia</option><option>English</option><option>Korean</option></select></div><button class="btn-r mt-2" onclick="showToast(\'Tersimpan!\')">Simpan</button></div></div>'
    /* Tarif */
    +'<div class="card"><p class="text-[10px] font-bold tracking-wider uppercase mb-3" style="color:var(--ow)">Tarif Ongkir per Jarak</p><div class="space-y-2"><div class="flex gap-2 items-center"><span class="text-xs flex-1" style="color:var(--ow)">0 — 3 km</span><span class="font-mono text-xs font-bold" style="color:var(--bl)">GRATIS</span></div><div class="flex gap-2 items-center"><span class="text-xs flex-1" style="color:var(--ow)">3 — 10 km</span><input class="inp" style="width:100px" value="8000"></div><div class="flex gap-2 items-center"><span class="text-xs flex-1" style="color:var(--ow)">10 — 25 km</span><input class="inp" style="width:100px" value="15000"></div><div class="flex gap-2 items-center"><span class="text-xs flex-1" style="color:var(--ow)">25+ km</span><input class="inp" style="width:100px" value="25000"></div><button class="btn-r mt-2" onclick="showToast(\'Tarif diperbarui!\')">Update Tarif</button></div></div>'
    /* Akun */
    +'<div class="card"><p class="text-[10px] font-bold tracking-wider uppercase mb-3" style="color:var(--ow)">Pengaturan Akun</p><div class="space-y-3"><div><label class="lbl">Password Lama</label><input type="password" class="inp" placeholder="••••••••"></div><div><label class="lbl">Password Baru</label><input type="password" class="inp" placeholder="••••••••"></div><button class="btn-r mt-2" onclick="showToast(\'Password diubah!\')">Ubah Password</button></div></div>'
    /* Role */
    +'<div class="card"><p class="text-[10px] font-bold tracking-wider uppercase mb-3" style="color:var(--ow)">Role & Hak Akses</p><table class="tbl"><thead><tr><th>Role</th><th>Akses</th></tr></thead><tbody><tr><td class="font-semibold" style="color:var(--wh)">Owner</td><td><span class="bdg bdg-ok">Full Access</span></td></tr><tr><td class="font-semibold" style="color:var(--wh)">Admin</td><td><span class="bdg bdg-in">Produk, Pesanan, Payment, Shipping, Customer, Promosi</span></td></tr><tr><td class="font-semibold" style="color:var(--wh)">Warehouse</td><td><span class="bdg bdg-pu">Produk, Inventory, Pesanan, Shipping</span></td></tr></tbody></table><button class="btn-r mt-3" style="padding:4px 11px;font-size:.65rem" onclick="showToast(\'Fitur kelola akses oleh Owner\')">Kelola Akses</button></div>'
    +'</div>';
}
