<?php

namespace Database\Seeders;

use App\Models\Expedition;
use Illuminate\Database\Seeder;

class ExpeditionSeeder extends Seeder
{
    public function run(): void
    {
        $expeditions = [
            [
                'name' => 'SAMUDRA INDO PERSADA',
                'rate_per_kg' => null,
                'rate_per_m3' => 865000,
            ],
            [
                'name' => 'CIPTA SAMUDRA LESTARI',
                'rate_per_kg' => null,
                'rate_per_m3' => 700000,
            ],
            [
                'name' => 'DEPO SRIL KALIMAS BARU',
                'rate_per_kg' => null,
                'rate_per_m3' => 750000,
            ],
            [
                'name' => 'KK EKSPRESS',
                'rate_per_kg' => 3800,
                'rate_per_m3' => 810000,
            ],
            [
                'name' => 'LINTAS SAMUDERA JAYA',
                'rate_per_kg' => 3200,
                'rate_per_m3' => null,
            ],
        ];

        foreach ($expeditions as $expedition) {
            Expedition::updateOrCreate(
                ['name' => $expedition['name']],
                $expedition
            );
        }
    }
}
