<?php

namespace Tests\Unit;

use App\Models\Expedition;
use App\Models\Product;
use App\Services\SalesOrderCalculatorService;
use Database\Seeders\ExpeditionSeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesOrderCalculatorServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_calculates_items_multi_expedition_and_cost_ratio_accurately(): void
    {
        $this->seed([
            ProductSeeder::class,
            ExpeditionSeeder::class,
        ]);

        $alkohol1000 = Product::query()->where('code', 'J1.2.ALK.03')->firstOrFail();
        $paracetamolDos = Product::query()->where('code', 'J5.6.PCT.01')->firstOrFail();

        $kkEkspress = Expedition::query()->where('name', 'KK EKSPRESS')->firstOrFail();
        $samudra = Expedition::query()->where('name', 'SAMUDRA INDO PERSADA')->firstOrFail();
        $lintas = Expedition::query()->where('name', 'LINTAS SAMUDERA JAYA')->firstOrFail();

        $service = new SalesOrderCalculatorService();

        // Item 1: qty=20, unit_price=1200, conversion=15, weight=15.11, vol=0.037
        // carton_raw = 20 / 15 = 1.333333... -> carton_qty = 1.33
        // subtotal_dpp = 24000.00
        // subtotal_weight_kg = round((20/15) * 15.11, 2) = 20.15
        // subtotal_volume_m3 = round((20/15) * 0.037, 2) = 0.05
        //
        // Item 2: qty=64, unit_price=800, conversion=64, weight=7.36, vol=0.063
        // carton_raw = 1.00 -> subtotal_dpp = 51200.00, weight = 7.36, vol = 0.06
        $result = $service->calculate(
            [
                ['product_id' => $alkohol1000->id, 'qty' => 20],
                ['product_id' => $paracetamolDos->id, 'qty' => 64],
            ],
            [$kkEkspress->id, $samudra->id, $lintas->id]
        );

        $this->assertSame(75200.0, $result['totals']['total_dpp']);
        $this->assertSame(27.51, $result['totals']['total_weight_kg']);
        $this->assertSame(0.11, $result['totals']['total_volume_m3']);

        // KK EKSPRESS: cost_kg = round(27.51 * 3800, 2) = 104538.00, cost_m3 = round(0.11 * 810000, 2) = 89100.00 -> max = 104538.00 (KG)
        // SAMUDRA INDO PERSADA: cost_m3 = round(0.11 * 865000, 2) = 95150.00 (M3)
        // LINTAS SAMUDERA JAYA: cost_kg = round(27.51 * 3200, 2) = 88032.00 (KG)
        // Total expedition cost = 104538 + 95150 + 88032 = 287720.00
        // Cost ratio = round((287720 / 75200) * 100, 2) = 382.61
        $this->assertSame(287720.0, $result['totals']['total_expedition_cost']);
        $this->assertSame(382.61, $result['totals']['cost_ratio']);

        $kkResult = collect($result['expeditions'])->firstWhere('expedition_id', $kkEkspress->id);
        $this->assertSame('KG', $kkResult['charge_basis']);
        $this->assertSame(104538.0, $kkResult['selected_cost']);
    }
}
