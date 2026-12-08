<x-app-layout title="Detail Surat Pesanan {{ $salesOrder->order_number }}">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-teal-700">
                    Detail Surat Pesanan
                </p>
                <h1 class="text-2xl font-bold text-slate-900 tabular-nums mt-0.5">
                    {{ $salesOrder->order_number }}
                </h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('sales-orders.index') }}" class="btn-secondary">
                    Kembali ke Daftar
                </a>
                <a href="{{ route('sales-orders.create') }}" class="btn-primary">
                    Buat Surat Pesanan Baru
                </a>
            </div>
        </div>

        <section class="glass-card p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <div class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Tanggal SP</div>
                    <div class="text-sm font-semibold text-slate-900 tabular-nums mt-1">
                        {{ $salesOrder->order_date->format('d F Y') }}
                    </div>
                </div>
                <div>
                    <div class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Customer</div>
                    <div class="text-sm font-semibold text-slate-900 mt-1">
                        {{ $salesOrder->customer->code }} — {{ $salesOrder->customer->name }}
                    </div>
                </div>
                <div>
                    <div class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Dibuat Oleh</div>
                    <div class="text-sm font-semibold text-slate-900 mt-1">
                        {{ $salesOrder->creator->name }}
                    </div>
                </div>
                <div>
                    <div class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Jumlah Ekspedisi</div>
                    <div class="text-sm font-semibold text-slate-900 tabular-nums mt-1">
                        {{ $salesOrder->expeditions->count() }} Ekspedisi Transit
                    </div>
                </div>
            </div>
        </section>

        <section class="glass-card p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">Rincian Produk &amp; Konversi Muatan</h2>
            <div class="so-table-wrap">
                <table class="so-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Deskripsi Produk</th>
                            <th class="text-right">Qty</th>
                            <th class="text-right">Jumlah Karton (KRT)</th>
                            <th class="text-right">Harga Satuan</th>
                            <th class="text-right">Subtotal DPP</th>
                            <th class="text-right">Berat (kg)</th>
                            <th class="text-right">Kubikasi (m3)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($salesOrder->items as $item)
                            <tr>
                                <td class="font-semibold text-slate-900 whitespace-nowrap">
                                    {{ $item->product->code }}
                                </td>
                                <td class="text-slate-800">
                                    {{ $item->product->description }}
                                </td>
                                <td class="text-right tabular-nums whitespace-nowrap">
                                    {{ number_format($item->qty, 0, ',', '.') }}
                                    <span class="unit-badge ml-1">{{ $item->product->unit }}</span>
                                </td>
                                <td class="text-right tabular-nums text-slate-700 whitespace-nowrap">
                                    {{ number_format($item->carton_qty, 2, ',', '.') }} {{ $item->product->cubic_unit }}
                                </td>
                                <td class="text-right tabular-nums text-slate-700 whitespace-nowrap">
                                    Rp {{ number_format($item->unit_price, 2, ',', '.') }}
                                </td>
                                <td class="text-right tabular-nums font-semibold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($item->subtotal_dpp, 2, ',', '.') }}
                                </td>
                                <td class="text-right tabular-nums text-slate-700 whitespace-nowrap">
                                    {{ number_format($item->subtotal_weight_kg, 2, ',', '.') }}
                                </td>
                                <td class="text-right tabular-nums text-slate-700 whitespace-nowrap">
                                    {{ number_format($item->subtotal_volume_m3, 2, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <section class="glass-card p-6 lg:col-span-7">
                <h2 class="text-base font-bold text-slate-900 mb-4">Rincian Perhitungan Ekspedisi Transit</h2>
                <div class="so-table-wrap">
                    <table class="so-table">
                        <thead>
                            <tr>
                                <th>Ekspedisi</th>
                                <th class="text-right">Biaya KG</th>
                                <th class="text-right">Biaya M3</th>
                                <th class="text-center">Dasar Tarif</th>
                                <th class="text-right">Biaya Terpilih</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($salesOrder->expeditions as $exp)
                                <tr>
                                    <td class="font-semibold text-slate-900">
                                        {{ $exp->expedition->name }}
                                    </td>
                                    <td class="text-right tabular-nums whitespace-nowrap {{ $exp->charge_basis === 'KG' ? 'cost-highlight' : 'text-slate-600' }}">
                                        {{ $exp->expedition->rate_per_kg !== null ? 'Rp '.number_format($exp->calculated_kg_cost, 2, ',', '.') : '-' }}
                                    </td>
                                    <td class="text-right tabular-nums whitespace-nowrap {{ $exp->charge_basis === 'M3' ? 'cost-highlight' : 'text-slate-600' }}">
                                        {{ $exp->expedition->rate_per_m3 !== null ? 'Rp '.number_format($exp->calculated_m3_cost, 2, ',', '.') : '-' }}
                                    </td>
                                    <td class="text-center">
                                        <span class="basis-badge">{{ $exp->charge_basis }}</span>
                                    </td>
                                    <td class="text-right tabular-nums cost-highlight whitespace-nowrap">
                                        Rp {{ number_format($exp->selected_cost, 2, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="glass-card p-6 lg:col-span-5 space-y-3">
                <h2 class="text-base font-bold text-slate-900 mb-3">Ringkasan Total</h2>
                <div class="summary-metric flex items-center justify-between">
                    <span class="text-sm text-slate-600">Total DPP</span>
                    <span class="text-sm font-bold text-slate-900 tabular-nums">
                        Rp {{ number_format($salesOrder->total_dpp, 2, ',', '.') }}
                    </span>
                </div>
                <div class="summary-metric flex items-center justify-between">
                    <span class="text-sm text-slate-600">Total Berat</span>
                    <span class="text-sm font-bold text-slate-900 tabular-nums">
                        {{ number_format($salesOrder->total_weight_kg, 2, ',', '.') }} kg
                    </span>
                </div>
                <div class="summary-metric flex items-center justify-between">
                    <span class="text-sm text-slate-600">Total Kubikasi</span>
                    <span class="text-sm font-bold text-slate-900 tabular-nums">
                        {{ number_format($salesOrder->total_volume_m3, 2, ',', '.') }} m3
                    </span>
                </div>
                <div class="summary-metric summary-metric-accent flex items-center justify-between">
                    <span class="text-sm font-medium text-teal-800">Total Biaya Ekspedisi</span>
                    <span class="text-base font-bold text-teal-800 tabular-nums">
                        Rp {{ number_format($salesOrder->total_expedition_cost, 2, ',', '.') }}
                    </span>
                </div>
                <div class="summary-metric summary-metric-accent flex items-center justify-between">
                    <span class="text-sm font-medium text-teal-800">Cost Ratio</span>
                    <span class="text-lg font-bold text-teal-800 tabular-nums">
                        {{ number_format($salesOrder->cost_ratio, 2, ',', '.') }}%
                    </span>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
