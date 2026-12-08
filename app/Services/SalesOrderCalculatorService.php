<?php

namespace App\Services;

use App\Models\Expedition;
use App\Models\Product;
use App\Models\SalesOrder;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class SalesOrderCalculatorService
{
    /**
     * Calculate line items, header totals, expedition costs, and cost ratio.
     *
     * @param  array<int, array{product_id: int|string, qty: int|string}>  $rawItems
     * @param  array<int, int|string>  $expeditionIds
     * @return array{
     *     items: array<int, array<string, mixed>>,
     *     expeditions: array<int, array<string, mixed>>,
     *     totals: array{
     *         total_dpp: float,
     *         total_weight_kg: float,
     *         total_volume_m3: float,
     *         total_expedition_cost: float,
     *         cost_ratio: float
     *     }
     * }
     */
    public function calculate(array $rawItems, array $expeditionIds): array
    {
        $productIds = collect($rawItems)->pluck('product_id')->unique()->all();
        /** @var Collection<int, Product> $products */
        $products = Product::query()->whereIn('id', $productIds)->get()->keyBy('id');

        $calculatedItems = [];
        $totalDpp = 0.0;
        $totalWeightKg = 0.0;
        $totalVolumeM3 = 0.0;

        foreach ($rawItems as $rawItem) {
            $product = $products->get((int) $rawItem['product_id']);
            if (! $product) {
                continue;
            }

            $qty = (int) $rawItem['qty'];
            $itemResult = $this->calculateItem($product, $qty);
            $calculatedItems[] = $itemResult;

            $totalDpp += $itemResult['subtotal_dpp'];
            $totalWeightKg += $itemResult['subtotal_weight_kg'];
            $totalVolumeM3 += $itemResult['subtotal_volume_m3'];
        }

        $totalDpp = round($totalDpp, 2);
        $totalWeightKg = round($totalWeightKg, 2);
        $totalVolumeM3 = round($totalVolumeM3, 2);

        /** @var Collection<int, Expedition> $expeditions */
        $expeditions = Expedition::query()->whereIn('id', $expeditionIds)->get()->keyBy('id');
        $calculatedExpeditions = [];
        $totalExpeditionCost = 0.0;

        foreach (collect($expeditionIds)->unique() as $expeditionId) {
            $expedition = $expeditions->get((int) $expeditionId);
            if (! $expedition) {
                continue;
            }

            $expeditionResult = $this->calculateExpedition($expedition, $totalWeightKg, $totalVolumeM3);
            $calculatedExpeditions[] = $expeditionResult;
            $totalExpeditionCost += $expeditionResult['selected_cost'];
        }

        $totalExpeditionCost = round($totalExpeditionCost, 2);
        $costRatio = $totalDpp > 0 ? round(($totalExpeditionCost / $totalDpp) * 100, 2) : 0.0;

        return [
            'items' => $calculatedItems,
            'expeditions' => $calculatedExpeditions,
            'totals' => [
                'total_dpp' => $totalDpp,
                'total_weight_kg' => $totalWeightKg,
                'total_volume_m3' => $totalVolumeM3,
                'total_expedition_cost' => $totalExpeditionCost,
                'cost_ratio' => $costRatio,
            ],
        ];
    }

    /**
     * Calculate a single sales order line item.
     *
     * @return array{
     *     product_id: int,
     *     qty: int,
     *     unit_price: float,
     *     subtotal_dpp: float,
     *     carton_qty: float,
     *     subtotal_weight_kg: float,
     *     subtotal_volume_m3: float
     * }
     */
    public function calculateItem(Product $product, int $qty): array
    {
        $unitPrice = (float) $product->unit_price;
        $conversion = max(1, (int) $product->conversion);
        $cartonRaw = $qty / $conversion;

        return [
            'product_id' => $product->id,
            'qty' => $qty,
            'unit_price' => round($unitPrice, 2),
            'subtotal_dpp' => round($qty * $unitPrice, 2),
            'carton_qty' => round($cartonRaw, 2),
            'subtotal_weight_kg' => round($cartonRaw * (float) $product->weight_kg_per_carton, 2),
            'subtotal_volume_m3' => round($cartonRaw * (float) $product->volume_m3_per_carton, 2),
        ];
    }

    /**
     * Calculate shipping cost for a single expedition using KG, M3, or max(KG, M3).
     *
     * @return array{
     *     expedition_id: int,
     *     calculated_kg_cost: float,
     *     calculated_m3_cost: float,
     *     selected_cost: float,
     *     charge_basis: string
     * }
     */
    public function calculateExpedition(Expedition $expedition, float $totalWeightKg, float $totalVolumeM3): array
    {
        $hasKgRate = $expedition->rate_per_kg !== null;
        $hasM3Rate = $expedition->rate_per_m3 !== null;

        $costKg = $hasKgRate ? round($totalWeightKg * (float) $expedition->rate_per_kg, 2) : 0.0;
        $costM3 = $hasM3Rate ? round($totalVolumeM3 * (float) $expedition->rate_per_m3, 2) : 0.0;

        if ($hasKgRate && $hasM3Rate) {
            $chargeBasis = $costKg >= $costM3 ? 'KG' : 'M3';
            $selectedCost = max($costKg, $costM3);
        } elseif ($hasKgRate) {
            $chargeBasis = 'KG';
            $selectedCost = $costKg;
        } else {
            $chargeBasis = 'M3';
            $selectedCost = $costM3;
        }

        return [
            'expedition_id' => $expedition->id,
            'calculated_kg_cost' => $costKg,
            'calculated_m3_cost' => $costM3,
            'selected_cost' => round($selectedCost, 2),
            'charge_basis' => $chargeBasis,
        ];
    }

    /**
     * Generate sequential monthly Sales Order number (e.g. SP-202612-0001).
     */
    public function generateOrderNumber(string $orderDate): string
    {
        $prefix = 'SP-'.Carbon::parse($orderDate)->format('Ym').'-';

        $latestOrder = SalesOrder::query()
            ->where('order_number', 'like', $prefix.'%')
            ->orderByDesc('order_number')
            ->first();

        $nextSequence = 1;
        if ($latestOrder) {
            $lastSequence = (int) substr($latestOrder->order_number, strlen($prefix));
            $nextSequence = $lastSequence + 1;
        }

        return $prefix.str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
    }
}
