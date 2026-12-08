<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSalesOrderRequest;
use App\Models\Customer;
use App\Models\Expedition;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Services\SalesOrderCalculatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SalesOrderController extends Controller
{
    public function index(): View
    {
        $salesOrders = SalesOrder::query()
            ->with(['customer', 'expeditions.expedition'])
            ->latest('order_date')
            ->latest('id')
            ->paginate(15);

        return view('sales-orders.index', compact('salesOrders'));
    }

    public function create(): View
    {
        $customers = Customer::query()->orderBy('name')->get();
        $products = Product::query()->orderBy('code')->get();
        $expeditions = Expedition::query()->orderBy('name')->get();

        return view('sales-orders.create', compact('customers', 'products', 'expeditions'));
    }

    public function store(
        StoreSalesOrderRequest $request,
        SalesOrderCalculatorService $calculator
    ): RedirectResponse {
        $validated = $request->validated();
        $calculated = $calculator->calculate($validated['items'], $validated['expedition_ids']);

        $salesOrder = DB::transaction(function () use ($validated, $calculated, $calculator): SalesOrder {
            $order = SalesOrder::query()->create([
                'order_number' => $calculator->generateOrderNumber($validated['order_date']),
                'order_date' => $validated['order_date'],
                'customer_id' => $validated['customer_id'],
                'total_dpp' => $calculated['totals']['total_dpp'],
                'total_weight_kg' => $calculated['totals']['total_weight_kg'],
                'total_volume_m3' => $calculated['totals']['total_volume_m3'],
                'total_expedition_cost' => $calculated['totals']['total_expedition_cost'],
                'cost_ratio' => $calculated['totals']['cost_ratio'],
                'created_by' => Auth::id(),
            ]);

            $order->items()->createMany($calculated['items']);
            $order->expeditions()->createMany($calculated['expeditions']);

            return $order;
        });

        return redirect()
            ->route('sales-orders.show', $salesOrder)
            ->with('status', "Surat Pesanan {$salesOrder->order_number} berhasil disimpan.");
    }

    public function show(SalesOrder $salesOrder): View
    {
        $salesOrder->load([
            'customer',
            'creator',
            'items.product',
            'expeditions.expedition',
        ]);

        return view('sales-orders.show', compact('salesOrder'));
    }
}
