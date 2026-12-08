<x-app-layout title="Daftar Surat Pesanan">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Daftar Surat Pesanan</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Riwayat pencatatan Surat Pesanan, konversi muatan, biaya ekspedisi transit, dan Cost Ratio.
                </p>
            </div>
            <a href="{{ route('sales-orders.create') }}" class="btn-primary shrink-0">
                Buat Surat Pesanan
            </a>
        </div>

        <section class="glass-card p-6">
            <div class="so-table-wrap">
                <table class="so-table">
                    <thead>
                        <tr>
                            <th>No. SP</th>
                            <th>Tanggal</th>
                            <th>Customer</th>
                            <th>Rute / Ekspedisi</th>
                            <th class="text-right">Total DPP</th>
                            <th class="text-right">Berat (kg)</th>
                            <th class="text-right">Kubikasi (m3)</th>
                            <th class="text-right">Biaya Ekspedisi</th>
                            <th class="text-right">Cost Ratio</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($salesOrders as $order)
                            <tr>
                                <td class="font-semibold text-slate-900 tabular-nums whitespace-nowrap">
                                    {{ $order->order_number }}
                                </td>
                                <td class="text-slate-700 tabular-nums whitespace-nowrap">
                                    {{ $order->order_date->format('d/m/Y') }}
                                </td>
                                <td class="text-slate-800 font-medium">
                                    {{ $order->customer->name }}
                                </td>
                                <td class="text-slate-600">
                                    <span class="font-medium text-slate-800">{{ $order->expeditions->count() }} Ekspedisi</span>
                                    <div class="text-xs text-slate-500">
                                        {{ $order->expeditions->map(fn ($item) => $item->expedition?->name)->filter()->implode(' -> ') }}
                                    </div>
                                </td>
                                <td class="text-right tabular-nums font-medium text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($order->total_dpp, 2, ',', '.') }}
                                </td>
                                <td class="text-right tabular-nums text-slate-700 whitespace-nowrap">
                                    {{ number_format($order->total_weight_kg, 2, ',', '.') }}
                                </td>
                                <td class="text-right tabular-nums text-slate-700 whitespace-nowrap">
                                    {{ number_format($order->total_volume_m3, 2, ',', '.') }}
                                </td>
                                <td class="text-right tabular-nums font-semibold text-teal-700 whitespace-nowrap">
                                    Rp {{ number_format($order->total_expedition_cost, 2, ',', '.') }}
                                </td>
                                <td class="text-right tabular-nums font-bold text-slate-900 whitespace-nowrap">
                                    {{ number_format($order->cost_ratio, 2, ',', '.') }}%
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <a href="{{ route('sales-orders.show', $order) }}" class="btn-secondary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-slate-500 py-10">
                                    Belum ada Surat Pesanan yang tercatat. Klik tombol Buat Surat Pesanan untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($salesOrders->hasPages())
                <div class="mt-6">
                    {{ $salesOrders->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
