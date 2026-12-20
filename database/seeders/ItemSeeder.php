<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all()->pluck('id', 'name');

        $items = [
            // 1. Tenda K2 (20K)
            [
                'category_id' => $categories['Tenda'],
                'code' => 'TND-001',
                'name' => 'Tenda K2 (Kapasitas 2 Orang)',
                'description' => 'Tenda dome double layer kapasitas 2 orang, tahan hujan deras dan badai angin gunung.',
                'photo' => 'images/items/tenda-k2.jpg',
                'daily_price' => 20000,
                'total_stock' => 10,
                'damaged_stock' => 0,
                'replacement_value' => 500000,
                'is_active' => true,
            ],
            // 2. Carrier 50/55L (25K)
            [
                'category_id' => $categories['Carrier'],
                'code' => 'CRR-001',
                'name' => 'Carrier 50/55L',
                'description' => 'Ransel carrier pendakian kapasitas 50-55 liter dengan backsystem ergonomis dan raincover.',
                'photo' => 'images/items/carrier-50l.jpg',
                'daily_price' => 25000,
                'total_stock' => 12,
                'damaged_stock' => 0,
                'replacement_value' => 750000,
                'is_active' => true,
            ],
            // 3. Hydropack (15K)
            [
                'category_id' => $categories['Carrier'],
                'code' => 'HDP-001',
                'name' => 'Hydropack Trail Running',
                'description' => 'Tas punggung hydropack ultralight untuk lari lintas alam dan pendakian tektok cepat.',
                'photo' => 'images/items/hydropack.jpg',
                'daily_price' => 15000,
                'total_stock' => 8,
                'damaged_stock' => 0,
                'replacement_value' => 350000,
                'is_active' => true,
            ],
            // 4. Daypack (12-18K -> 15K)
            [
                'category_id' => $categories['Carrier'],
                'code' => 'DYP-001',
                'name' => 'Daypack 20-30L',
                'description' => 'Tas ransel summit/daypack 20-30 liter praktis untuk summit attack atau perlengkapan ringan harian.',
                'photo' => 'images/items/daypack.jpg',
                'daily_price' => 15000,
                'total_stock' => 10,
                'damaged_stock' => 0,
                'replacement_value' => 350000,
                'is_active' => true,
            ],
            // 5. Sleeping Bag (20K)
            [
                'category_id' => $categories['Sleeping Bag'],
                'code' => 'SLB-001',
                'name' => 'Sleeping Bag Polar Tebal',
                'description' => 'Kantong tidur lapisan dalam polar hangat dan nyaman untuk menjaga suhu tubuh di udara dingin pegunungan.',
                'photo' => 'images/items/sleeping-bag.jpg',
                'daily_price' => 20000,
                'total_stock' => 15,
                'damaged_stock' => 0,
                'replacement_value' => 250000,
                'is_active' => true,
            ],
            // 6. Jaket Gorpcore (20-30K -> 25K)
            [
                'category_id' => $categories['Pakaian'],
                'size' => 'M, L, XL',
                'code' => 'JKT-001',
                'name' => 'Jaket Gorpcore Waterproof',
                'description' => 'Jaket outdoor gorpcore tahan air (waterproof) dan tahan angin (windproof) dengan penutup kepala terpadu.',
                'photo' => 'images/items/jaket-gorpcore.jpg',
                'daily_price' => 25000,
                'total_stock' => 8,
                'damaged_stock' => 0,
                'replacement_value' => 450000,
                'is_active' => true,
            ],
            // 7. Jaket Puffer (20-30K -> 25K)
            [
                'category_id' => $categories['Pakaian'],
                'size' => 'M, L, XL',
                'code' => 'JKT-002',
                'name' => 'Jaket Puffer Down Hangat',
                'description' => 'Jaket puffer insulasi bulu hangat untuk menghadapi cuaca dingin ekstrem di area camp malam hari.',
                'photo' => 'images/items/jaket-puffer.jpg',
                'daily_price' => 25000,
                'total_stock' => 6,
                'damaged_stock' => 0,
                'replacement_value' => 450000,
                'is_active' => true,
            ],
            // 8. Baselayer Cewe (15K)
            [
                'category_id' => $categories['Pakaian'],
                'size' => 'M, L',
                'code' => 'BSL-001',
                'name' => 'Baselayer Cewe Quickdry',
                'description' => 'Pakaian dalaman teknikal wanita berpori, menyerap keringat dan menjaga sirkulasi udara optimal.',
                'photo' => 'images/items/baselayer-cewe.jpg',
                'daily_price' => 15000,
                'total_stock' => 8,
                'damaged_stock' => 0,
                'replacement_value' => 150000,
                'is_active' => true,
            ],
            // 9. Baselayer Cowo (10K)
            [
                'category_id' => $categories['Pakaian'],
                'size' => 'M, L, XL',
                'code' => 'BSL-002',
                'name' => 'Baselayer Cowo Quickdry',
                'description' => 'Pakaian dalaman teknikal pria stretch quickdry, elastis dan nyaman untuk mobilitas tinggi saat mendaki.',
                'photo' => 'images/items/baselayer-cowo.jpg',
                'daily_price' => 10000,
                'total_stock' => 10,
                'damaged_stock' => 0,
                'replacement_value' => 150000,
                'is_active' => true,
            ],
            // 10. Sepatu Hiking/Running (20K)
            [
                'category_id' => $categories['Pakaian'],
                'size' => '39 - 43',
                'code' => 'SPT-001',
                'name' => 'Sepatu Hiking / Running',
                'description' => 'Sepatu gunung dan trail running dengan sol tapak kasar mencengkeram kuat (anti-slip) di medan licin dan berbatu.',
                'photo' => 'images/items/sepatu-hiking.jpg',
                'daily_price' => 20000,
                'total_stock' => 8,
                'damaged_stock' => 0,
                'replacement_value' => 550000,
                'is_active' => true,
            ],
            // 11. Celana Tracking (10-20K -> 15K)
            [
                'category_id' => $categories['Pakaian'],
                'size' => 'M, L, XL',
                'code' => 'CLN-001',
                'name' => 'Celana Tracking Quickdry',
                'description' => 'Celana panjang pendakian bahan quickdry fleksibel, ringan dan cepat kering ketika terkena embun pagi.',
                'photo' => 'images/items/celana-tracking.jpg',
                'daily_price' => 15000,
                'total_stock' => 10,
                'damaged_stock' => 0,
                'replacement_value' => 200000,
                'is_active' => true,
            ],
            // 12. Matras (7K)
            [
                'category_id' => $categories['Matras'],
                'code' => 'MTR-001',
                'name' => 'Matras Camping Spon & Foil',
                'description' => 'Matras gulung spon dan aluminium foil isolator penahan dingin dan kelembapan lantai tanah tenda.',
                'photo' => 'images/items/matras.jpg',
                'daily_price' => 7000,
                'total_stock' => 20,
                'damaged_stock' => 0,
                'replacement_value' => 60000,
                'is_active' => true,
            ],
            // 13. Kompor Portable (10K)
            [
                'category_id' => $categories['Kompor & Nesting'],
                'code' => 'KMP-001',
                'name' => 'Kompor Portable Windproof',
                'description' => 'Kompor gas portable mini dilengkapi pelindung angin dan pemantik otomatis yang praktis.',
                'photo' => 'images/items/kompor-portable.jpg',
                'daily_price' => 10000,
                'total_stock' => 12,
                'damaged_stock' => 0,
                'replacement_value' => 150000,
                'is_active' => true,
            ],
            // 14. Nesting (15K)
            [
                'category_id' => $categories['Kompor & Nesting'],
                'code' => 'NST-001',
                'name' => 'Nesting Set Masak Outdoor',
                'description' => 'Set peralatan masak camping berbahan aluminium anodized lengkap (panci wajan bersarang) untuk 2-3 orang.',
                'photo' => 'images/items/nesting.jpg',
                'daily_price' => 15000,
                'total_stock' => 10,
                'damaged_stock' => 0,
                'replacement_value' => 180000,
                'is_active' => true,
            ],
            // 15. Headlamp (8K)
            [
                'category_id' => $categories['Penerangan'],
                'code' => 'HLP-001',
                'name' => 'Headlamp LED Outdoor',
                'description' => 'Lampu kepala LED fokus terang dengan tali strap elastis tahan guncangan untuk navigasi malam hari.',
                'photo' => 'images/items/headlamp.jpg',
                'daily_price' => 8000,
                'total_stock' => 15,
                'damaged_stock' => 0,
                'replacement_value' => 90000,
                'is_active' => true,
            ],
            // 16. Lampu Tenda (5K)
            [
                'category_id' => $categories['Penerangan'],
                'code' => 'LMP-001',
                'name' => 'Lampu Tenda Lentera Gantung',
                'description' => 'Lentera gantung tenda LED dengan pencahayaan 360 derajat yang merata dan hemat daya.',
                'photo' => 'images/items/lampu-tenda.jpg',
                'daily_price' => 5000,
                'total_stock' => 12,
                'damaged_stock' => 0,
                'replacement_value' => 75000,
                'is_active' => true,
            ],
            // 17. Tracking Pole (10K)
            [
                'category_id' => $categories['Aksesori'],
                'code' => 'TRK-001',
                'name' => 'Tracking Pole Duralumin Anti-Shock',
                'description' => 'Tongkat pendakian duralumin kuat dengan peredam kejut pegas untuk mengurangi beban pada lutut saat turun gunung.',
                'photo' => 'images/items/tracking-pole.jpg',
                'daily_price' => 10000,
                'total_stock' => 14,
                'damaged_stock' => 0,
                'replacement_value' => 120000,
                'is_active' => true,
            ],
            // 18. Topi Rimba (5K)
            [
                'category_id' => $categories['Aksesori'],
                'code' => 'TPI-001',
                'name' => 'Topi Rimba (Boonie Hat)',
                'description' => 'Topi rimba bertepi lebar dengan tali dagu, menjaga kepala dan leher dari sengatan sinar ultraviolet matahari.',
                'photo' => 'images/items/topi-rimba.jpg',
                'daily_price' => 5000,
                'total_stock' => 15,
                'damaged_stock' => 0,
                'replacement_value' => 65000,
                'is_active' => true,
            ],
            // 19. Topi (5K)
            [
                'category_id' => $categories['Aksesori'],
                'code' => 'TPI-002',
                'name' => 'Topi Outdoor Casual',
                'description' => 'Topi baseball cap kasual outdoor berbahan kain breathable nyaman dipakai saat trekking siang hari.',
                'photo' => 'images/items/topi.jpg',
                'daily_price' => 5000,
                'total_stock' => 15,
                'damaged_stock' => 0,
                'replacement_value' => 50000,
                'is_active' => true,
            ],
            // 20. Gelas Carabiner (3K)
            [
                'category_id' => $categories['Kompor & Nesting'],
                'code' => 'GLS-001',
                'name' => 'Gelas Carabiner Stainless',
                'description' => 'Cangkir minum kopi/teh bahan stainless steel anti karat dengan gagang carabiner yang mudah digantung di tas.',
                'photo' => 'images/items/gelas-carabiner.jpg',
                'daily_price' => 3000,
                'total_stock' => 16,
                'damaged_stock' => 0,
                'replacement_value' => 45000,
                'is_active' => true,
            ],
            // 21. Sarung Tangan (5K)
            [
                'category_id' => $categories['Aksesori'],
                'code' => 'SRG-001',
                'name' => 'Sarung Tangan Gunung Polar',
                'description' => 'Sarung tangan polar windproof tebal dengan telapak grip karet untuk memegang tracking pole dan batu gunung.',
                'photo' => 'images/items/sarung-tangan.jpg',
                'daily_price' => 5000,
                'total_stock' => 12,
                'damaged_stock' => 0,
                'replacement_value' => 50000,
                'is_active' => true,
            ],
            // 22. Kacamata (5K)
            [
                'category_id' => $categories['Aksesori'],
                'code' => 'KCM-001',
                'name' => 'Kacamata Outdoor UV Polarized',
                'description' => 'Kacamata hitam sporty anti silau dengan filter UV polarized, melindungi pandangan dari terik matahari dan debu.',
                'photo' => 'images/items/kacamata.jpg',
                'daily_price' => 5000,
                'total_stock' => 10,
                'damaged_stock' => 0,
                'replacement_value' => 65000,
                'is_active' => true,
            ],
            // 23. Kain Tenun + Slayer (8K)
            [
                'category_id' => $categories['Aksesori'],
                'code' => 'TNN-001',
                'name' => 'Kain Tenun + Slayer',
                'description' => 'Paket kain tenun etnik nusantara yang estetik untuk foto di puncak gunung serta slayer bandana serbaguna.',
                'photo' => 'images/items/kain-tenun-slayer.jpg',
                'daily_price' => 8000,
                'total_stock' => 12,
                'damaged_stock' => 0,
                'replacement_value' => 85000,
                'is_active' => true,
            ],
            // 24. Kupluk (5K)
            [
                'category_id' => $categories['Aksesori'],
                'code' => 'KPK-001',
                'name' => 'Kupluk Gunung Wool Beanie',
                'description' => 'Kupluk rajut hangat pelindung kepala dan telinga saat beristirahat dan tidur di tenda.',
                'photo' => 'images/items/kupluk.jpg',
                'daily_price' => 5000,
                'total_stock' => 15,
                'damaged_stock' => 0,
                'replacement_value' => 50000,
                'is_active' => true,
            ],
            // 25. Emergency Blanket (10K) - DIJUAL
            [
                'category_id' => $categories['Aksesori'],
                'type' => 'sale',
                'code' => 'EMG-001',
                'name' => 'Emergency Blanket Thermal',
                'description' => 'Selimut darurat bahan foil aluminium pemantul panas tubuh hingga 90% untuk pencegahan hipotermia darurat.',
                'photo' => 'images/items/emergency-blanket.jpg',
                'daily_price' => 10000,
                'total_stock' => 20,
                'damaged_stock' => 0,
                'replacement_value' => 35000,
                'is_active' => true,
            ],
            // 26. Jas Hujan (8K) - DIJUAL
            [
                'category_id' => $categories['Pakaian'],
                'type' => 'sale',
                'size' => 'All Size (Fit to XL)',
                'code' => 'JSH-001',
                'name' => 'Jas Hujan Outdoor Waterproof',
                'description' => 'Jas hujan ponco/setelan tahan air badai dan angin kencang, perlengkapan wajib keselamatan pendakian.',
                'photo' => 'images/items/jas-hujan.jpg',
                'daily_price' => 8000,
                'total_stock' => 15,
                'damaged_stock' => 0,
                'replacement_value' => 90000,
                'is_active' => true,
            ],
            // 27. Gas Portable (20K)
            [
                'category_id' => $categories['Kompor & Nesting'],
                'code' => 'GAS-001',
                'name' => 'Gas Portable Butane Kaleng 230g',
                'description' => 'Tabung gas kaleng butane portabel bahan bakar masak praktis dan aman untuk kompor outdoor.',
                'photo' => 'images/items/gas-portable.jpg',
                'daily_price' => 20000,
                'total_stock' => 25,
                'damaged_stock' => 0,
                'replacement_value' => 25000,
                'is_active' => true,
            ],
            // 28. Hand Warmer (13K) - DIJUAL
            [
                'category_id' => $categories['Aksesori'],
                'type' => 'sale',
                'code' => 'HWR-001',
                'name' => 'Hand Warmer Pad Penghangat Tubuh',
                'description' => 'Bantalan penghangat saku instan tahan 8-10 jam untuk menghangatkan tangan dan tubuh saat suhu sangat dingin.',
                'photo' => 'images/items/hand-warmer.jpg',
                'daily_price' => 13000,
                'total_stock' => 25,
                'damaged_stock' => 0,
                'replacement_value' => 20000,
                'is_active' => true,
            ],
            // 29. Baterai ABC/pasang (5K) - DIJUAL
            [
                'category_id' => $categories['Penerangan'],
                'type' => 'sale',
                'code' => 'BAT-001',
                'name' => 'Baterai ABC Alkaline (1 Pasang)',
                'description' => 'Sepasang baterai alkaline berkualitas tahan lama untuk daya senter kepala (headlamp) dan lentera tenda.',
                'photo' => 'images/items/baterai-abc.jpg',
                'daily_price' => 5000,
                'total_stock' => 30,
                'damaged_stock' => 0,
                'replacement_value' => 15000,
                'is_active' => true,
            ],
        ];

        foreach ($items as $itemData) {
            Item::updateOrCreate(['code' => $itemData['code']], $itemData);
        }
    }
}
