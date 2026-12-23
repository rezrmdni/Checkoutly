<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CafeMenuSeeder extends Seeder
{
    public function run(): void
    {
        $menu = [
            'Signature Coffee' => [
                ['sku' => 'SIG-KSGA-001', 'name' => 'Es Kopi Susu Gula Aren', 'stock' => 50, 'purchase_price' => 8000, 'selling_price' => 22000],
                ['sku' => 'SIG-BSLT-002', 'name' => 'Butterscotch Sea Salt Latte', 'stock' => 50, 'purchase_price' => 10000, 'selling_price' => 26000],
                ['sku' => 'SIG-SCMC-003', 'name' => 'Salted Caramel Macchiato', 'stock' => 50, 'purchase_price' => 10000, 'selling_price' => 26000],
                ['sku' => 'SIG-PCLT-004', 'name' => 'Pandan Coconut Latte', 'stock' => 50, 'purchase_price' => 9500, 'selling_price' => 25000],
                ['sku' => 'SIG-HZCC-005', 'name' => 'Hazelnut Cream Coffee', 'stock' => 50, 'purchase_price' => 9500, 'selling_price' => 25000],
            ],
            'Classic Coffee / Espresso-Based' => [
                ['sku' => 'CLS-ESPR-001', 'name' => 'Espresso', 'stock' => 100, 'purchase_price' => 5000, 'selling_price' => 15000],
                ['sku' => 'CLS-AMRC-002', 'name' => 'Americano (Hot/Iced)', 'stock' => 100, 'purchase_price' => 5500, 'selling_price' => 18000],
                ['sku' => 'CLS-CPCN-003', 'name' => 'Cappuccino', 'stock' => 50, 'purchase_price' => 8000, 'selling_price' => 23000],
                ['sku' => 'CLS-CLAT-004', 'name' => 'Café Latte', 'stock' => 50, 'purchase_price' => 8000, 'selling_price' => 23000],
                ['sku' => 'CLS-CMOC-005', 'name' => 'Café Mocha', 'stock' => 50, 'purchase_price' => 9500, 'selling_price' => 25000],
            ],
            'Manual Brew' => [
                ['sku' => 'MNB-V60P-001', 'name' => 'V60 Pour Over (Single Origin)', 'stock' => 40, 'purchase_price' => 9000, 'selling_price' => 28000],
                ['sku' => 'MNB-JPIC-002', 'name' => 'Japanese Iced Coffee', 'stock' => 40, 'purchase_price' => 9000, 'selling_price' => 28000],
                ['sku' => 'MNB-AERO-003', 'name' => 'AeroPress', 'stock' => 30, 'purchase_price' => 9000, 'selling_price' => 27000],
                ['sku' => 'MNB-FRPR-004', 'name' => 'French Press', 'stock' => 30, 'purchase_price' => 8500, 'selling_price' => 25000],
                ['sku' => 'MNB-CHMX-005', 'name' => 'Chemex', 'stock' => 25, 'purchase_price' => 11000, 'selling_price' => 32000],
            ],
            'Non-Coffee' => [
                ['sku' => 'NCF-MTCH-001', 'name' => 'Matcha Latte', 'stock' => 50, 'purchase_price' => 9500, 'selling_price' => 25000],
                ['sku' => 'NCF-DRKC-002', 'name' => 'Signature Dark Chocolate', 'stock' => 50, 'purchase_price' => 9000, 'selling_price' => 24000],
                ['sku' => 'NCF-RDVL-003', 'name' => 'Red Velvet Latte', 'stock' => 50, 'purchase_price' => 9000, 'selling_price' => 24000],
                ['sku' => 'NCF-TARO-004', 'name' => 'Taro Latte', 'stock' => 50, 'purchase_price' => 8500, 'selling_price' => 23000],
                ['sku' => 'NCF-CKCR-005', 'name' => 'Cookies & Cream', 'stock' => 40, 'purchase_price' => 10000, 'selling_price' => 26000],
            ],
            'Tea & Artisan Tea' => [
                ['sku' => 'TEA-ERLG-001', 'name' => 'Earl Grey Tea', 'stock' => 50, 'purchase_price' => 5000, 'selling_price' => 18000],
                ['sku' => 'TEA-CHML-002', 'name' => 'Chamomile Tea', 'stock' => 50, 'purchase_price' => 5500, 'selling_price' => 20000],
                ['sku' => 'TEA-LYCH-003', 'name' => 'Lychee Iced Tea', 'stock' => 50, 'purchase_price' => 7000, 'selling_price' => 22000],
                ['sku' => 'TEA-PEAC-004', 'name' => 'Peach Iced Tea', 'stock' => 50, 'purchase_price' => 7000, 'selling_price' => 22000],
                ['sku' => 'TEA-HNLM-005', 'name' => 'Honey Lemon Tea', 'stock' => 50, 'purchase_price' => 6500, 'selling_price' => 20000],
            ],
            'Mocktails & Refreshers' => [
                ['sku' => 'MCK-VMOJ-001', 'name' => 'Virgin Mojito', 'stock' => 40, 'purchase_price' => 8000, 'selling_price' => 25000],
                ['sku' => 'MCK-SPBM-002', 'name' => 'Sparkling Berry Mint', 'stock' => 40, 'purchase_price' => 8500, 'selling_price' => 26000],
                ['sku' => 'MCK-YKMG-003', 'name' => 'Yakult Mango', 'stock' => 40, 'purchase_price' => 8000, 'selling_price' => 24000],
                ['sku' => 'MCK-PFSQ-004', 'name' => 'Passion Fruit Squash', 'stock' => 40, 'purchase_price' => 7500, 'selling_price' => 24000],
                ['sku' => 'MCK-CLTN-005', 'name' => 'Cucumber Lime Tonic', 'stock' => 40, 'purchase_price' => 8000, 'selling_price' => 25000],
            ],
            'Pastry & Bakery' => [
                ['sku' => 'PST-BCRS-001', 'name' => 'Butter Croissant', 'stock' => 20, 'purchase_price' => 12000, 'selling_price' => 24000],
                ['sku' => 'PST-PACH-002', 'name' => 'Pain au Chocolat', 'stock' => 20, 'purchase_price' => 13500, 'selling_price' => 27000],
                ['sku' => 'PST-CRMP-003', 'name' => 'Cromboloni Pistachio', 'stock' => 15, 'purchase_price' => 18000, 'selling_price' => 35000],
                ['sku' => 'PST-CNMR-004', 'name' => 'Cinnamon Roll', 'stock' => 20, 'purchase_price' => 13000, 'selling_price' => 26000],
                ['sku' => 'PST-CHDN-005', 'name' => 'Cheese Danish', 'stock' => 20, 'purchase_price' => 12500, 'selling_price' => 25000],
            ],
            'Dessert & Cakes' => [
                ['sku' => 'DST-BRCC-001', 'name' => 'Burnt Cheesecake', 'stock' => 15, 'purchase_price' => 18000, 'selling_price' => 35000],
                ['sku' => 'DST-TRMS-002', 'name' => 'Classic Tiramisu', 'stock' => 15, 'purchase_price' => 17500, 'selling_price' => 35000],
                ['sku' => 'DST-FGBW-003', 'name' => 'Fudge Brownies', 'stock' => 20, 'purchase_price' => 12000, 'selling_price' => 25000],
                ['sku' => 'DST-BWFL-004', 'name' => 'Belgian Waffle (with Ice Cream)', 'stock' => 20, 'purchase_price' => 15000, 'selling_price' => 32000],
                ['sku' => 'DST-RDVC-005', 'name' => 'Red Velvet Cake', 'stock' => 15, 'purchase_price' => 16000, 'selling_price' => 32000],
            ],
            'Light Bites / Snacks' => [
                ['sku' => 'SNK-TFFR-001', 'name' => 'Truffle French Fries', 'stock' => 30, 'purchase_price' => 12000, 'selling_price' => 26000],
                ['sku' => 'SNK-MXPL-002', 'name' => 'Mix Platter (Sosis, Fries, Onion Rings)', 'stock' => 25, 'purchase_price' => 18000, 'selling_price' => 38000],
                ['sku' => 'SNK-SPCW-003', 'name' => 'Spicy Chicken Wings', 'stock' => 25, 'purchase_price' => 16000, 'selling_price' => 32000],
                ['sku' => 'SNK-CHNC-004', 'name' => 'Cheese Nachos', 'stock' => 25, 'purchase_price' => 14000, 'selling_price' => 28000],
                ['sku' => 'SNK-PGKC-005', 'name' => 'Pisang Goreng Keju Cokelat', 'stock' => 30, 'purchase_price' => 10000, 'selling_price' => 22000],
            ],
            'Main Course' => [
                ['sku' => 'MNC-CKRB-001', 'name' => 'Chicken Katsu Rice Bowl', 'stock' => 25, 'purchase_price' => 16000, 'selling_price' => 35000],
                ['sku' => 'MNC-BTRB-002', 'name' => 'Beef Teriyaki Rice Bowl', 'stock' => 25, 'purchase_price' => 20000, 'selling_price' => 42000],
                ['sku' => 'MNC-SPCB-003', 'name' => 'Spaghetti Carbonara', 'stock' => 25, 'purchase_price' => 17000, 'selling_price' => 36000],
                ['sku' => 'MNC-SPAO-004', 'name' => 'Spaghetti Aglio Olio', 'stock' => 25, 'purchase_price' => 15000, 'selling_price' => 34000],
                ['sku' => 'MNC-NGKS-005', 'name' => 'Nasi Goreng Kampung Spesial', 'stock' => 25, 'purchase_price' => 14000, 'selling_price' => 32000],
            ],
            'Mocktails' => [
                ['sku' => 'MCK-VMOJ-001', 'name' => 'Virgin Mojito', 'stock' => 40, 'purchase_price' => 8000, 'selling_price' => 25000],
                ['sku' => 'MCK-SPBM-002', 'name' => 'Sparkling Berry Mint', 'stock' => 40, 'purchase_price' => 8500, 'selling_price' => 26000],
                ['sku' => 'MCK-YKMG-003', 'name' => 'Yakult Mango', 'stock' => 40, 'purchase_price' => 8000, 'selling_price' => 24000],
                ['sku' => 'MCK-PFSQ-004', 'name' => 'Passion Fruit Squash', 'stock' => 40, 'purchase_price' => 7500, 'selling_price' => 24000],
                ['sku' => 'MCK-CLTN-005', 'name' => 'Cucumber Lime Tonic', 'stock' => 40, 'purchase_price' => 8000, 'selling_price' => 25000],
            ],
        ];

        foreach ($menu as $categoryName => $items) {
            $category = Category::firstOrCreate(
                ['name' => $categoryName],
                ['slug' => Str::slug($categoryName)]
            );

            foreach ($items as $item) {
                Product::updateOrCreate(
                    ['sku' => $item['sku']],
                    [
                        'category_id' => $category->id,
                        'name' => $item['name'],
                        'stock' => $item['stock'],
                        'purchase_price' => $item['purchase_price'],
                        'selling_price' => $item['selling_price'],
                    ]
                );
            }
        }
    }
}