<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'code' => 'J1.2.ALK.03',
                'description' => 'ALKOHOL 70% @1000 ML',
                'unit' => 'BTL',
                'cubic_unit' => 'KRT',
                'weight_kg_per_carton' => 15.11,
                'volume_m3_per_carton' => 0.037,
                'conversion' => 15,
                'unit_price' => 1200,
            ],
            [
                'code' => 'J4.2.PCT.02',
                'description' => 'PARACETAMOL SIRUP OGB @60 ML-48 BTL',
                'unit' => 'BTL',
                'cubic_unit' => 'KRT',
                'weight_kg_per_carton' => 4.59,
                'volume_m3_per_carton' => 0.012,
                'conversion' => 48,
                'unit_price' => 1500,
            ],
            [
                'code' => 'J4.2.PCD.02',
                'description' => 'PIMTRAKOL RASA CHERRY @60 ML-48 BTL',
                'unit' => 'BTL',
                'cubic_unit' => 'KRT',
                'weight_kg_per_carton' => 6.41,
                'volume_m3_per_carton' => 0.018,
                'conversion' => 50,
                'unit_price' => 1600,
            ],
            [
                'code' => 'J4.2.PLD.02',
                'description' => 'PIMTRAKOL RASA LEMON @60 ML - 48 BTL',
                'unit' => 'BTL',
                'cubic_unit' => 'KRT',
                'weight_kg_per_carton' => 6.41,
                'volume_m3_per_carton' => 0.018,
                'conversion' => 50,
                'unit_price' => 1600,
            ],
            [
                'code' => 'J5.6.PCT.01',
                'description' => 'PARACETAMOL 500 MG 10 STRIP @10 KAP',
                'unit' => 'DOS',
                'cubic_unit' => 'KRT',
                'weight_kg_per_carton' => 7.36,
                'volume_m3_per_carton' => 0.063,
                'conversion' => 64,
                'unit_price' => 800,
            ],
            [
                'code' => 'J1.2.ALK.01',
                'description' => 'ALKOHOL 70% @100 ML',
                'unit' => 'BTL',
                'cubic_unit' => 'KRT',
                'weight_kg_per_carton' => 10.37,
                'volume_m3_per_carton' => 0.022,
                'conversion' => 96,
                'unit_price' => 150,
            ],
            [
                'code' => 'J4.2.PPA.02',
                'description' => 'PIMACOLIN PLUS RASA APEL @60 ML',
                'unit' => 'BTL',
                'cubic_unit' => 'KRT',
                'weight_kg_per_carton' => 8.56,
                'volume_m3_per_carton' => 0.023,
                'conversion' => 96,
                'unit_price' => 1550,
            ],
            [
                'code' => 'J4.2.PMM.02',
                'description' => 'PIMACOLIN RASA MILK @60 ML',
                'unit' => 'BTL',
                'cubic_unit' => 'KRT',
                'weight_kg_per_carton' => 8.56,
                'volume_m3_per_carton' => 0.023,
                'conversion' => 96,
                'unit_price' => 1550,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['code' => $product['code']],
                $product
            );
        }
    }
}
