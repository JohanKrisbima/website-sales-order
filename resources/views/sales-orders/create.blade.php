<x-app-layout title="Buat Surat Pesanan">
    <x-slot:scripts>
        @vite(['resources/js/sales-order-form.js'])
    </x-slot:scripts>

    <div
        id="sales-order-app"
        class="space-y-6"
        data-products="{{ json_encode($products) }}"
        data-expeditions="{{ json_encode($expeditions) }}"
        data-old-items="{{ json_encode(old('items', [])) }}"
    >
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Buat Surat Pesanan</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Input pesanan produk, konversi karton otomatis, dan simulasi biaya multi-ekspedisi transit.
                </p>
            </div>
            <a href="{{ route('sales-orders.index') }}" class="btn-secondary shrink-0">
                Kembali ke Daftar
            </a>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                <p class="font-semibold mb-1">Periksa kembali input berikut:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('sales-orders.store') }}" class="space-y-6">
            @csrf

            <section class="glass-card p-6">
                <h2 class="text-base font-bold text-slate-900 mb-4">Informasi Surat Pesanan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="order_date" class="block text-sm font-medium text-slate-700 mb-1">
                            Tanggal SP
                        </label>
                        <input
                            id="order_date"
                            type="date"
                            name="order_date"
                            value="{{ old('order_date', now()->format('Y-m-d')) }}"
                            required
                            class="glass-input tabular-nums"
                        >
                    </div>

                    <div>
                        <label for="customer_id" class="block text-sm font-medium text-slate-700 mb-1">
                            Customer
                        </label>
                        <select id="customer_id" name="customer_id" required class="glass-input">
                            <option value="">-- Pilih Customer --</option>
                            @foreach ($customers as $customer)
                                <option
                                    value="{{ $customer->id }}"
                                    @selected((string) old('customer_id') === (string) $customer->id)
                                >
                                    {{ $customer->code }} — {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </section>

            <section class="glass-card p-6">
                <div class="flex items-center justify-between gap-4 mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Rincian Produk</h2>
                        <p class="text-xs text-slate-600 mt-0.5">
                            Input kuantitas dalam satuan terkecil (BTL/DOS). Konversi karton, DPP, berat, dan kubikasi dihitung otomatis.
                        </p>
                    </div>
                    <button type="button" id="add-item-row-btn" class="btn-secondary shrink-0">
                        + Tambah Baris
                    </button>
                </div>

                <div class="so-table-wrap">
                    <table class="so-table so-table-items">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th class="text-center">Satuan</th>
                                <th class="text-right">Jumlah Karton (KRT)</th>
                                <th class="text-right">Harga Satuan</th>
                                <th class="text-right">Subtotal DPP</th>
                                <th class="text-right">Berat (kg)</th>
                                <th class="text-right">Kubikasi (m3)</th>
                                <th class="text-center">Hapus</th>
                            </tr>
                        </thead>
                        <tbody id="order-items-body"></tbody>
                    </table>
                </div>
            </section>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <section class="glass-card p-6 lg:col-span-5">
                    <h2 class="text-base font-bold text-slate-900 mb-1">Pilih Ekspedisi (Transit)</h2>
                    <p class="text-xs text-slate-600 mb-4">
                        Pilih 1 atau lebih ekspedisi. Jika ekspedisi memiliki tarif KG dan m3, sistem mengambil biaya terbesar.
                    </p>

                    @php
                        $oldExpeditions = collect(old('expedition_ids', []))->map(fn ($id) => (string) $id)->all();
                    @endphp

                    <div id="expedition-options-list" class="space-y-2.5">
                        @foreach ($expeditions as $expedition)
                            <label class="expedition-option">
                                <div class="flex items-start gap-3">
                                    <input
                                        type="checkbox"
                                        name="expedition_ids[]"
                                        value="{{ $expedition->id }}"
                                        class="expedition-checkbox mt-1 rounded border-slate-300 text-teal-700 focus:ring-teal-700"
                                        @checked(in_array((string) $expedition->id, $oldExpeditions, true))
                                    >
                                    <div>
                                        <div class="text-sm font-semibold text-slate-900">
                                            {{ $expedition->name }}
                                        </div>
                                        <div class="text-xs text-slate-600 tabular-nums mt-0.5">
                                            @if ($expedition->rate_per_kg !== null)
                                                KG: Rp {{ number_format($expedition->rate_per_kg, 0, ',', '.') }}
                                            @endif
                                            @if ($expedition->rate_per_kg !== null && $expedition->rate_per_m3 !== null)
                                                |
                                            @endif
                                            @if ($expedition->rate_per_m3 !== null)
                                                M3: Rp {{ number_format($expedition->rate_per_m3, 0, ',', '.') }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </section>

                <section class="glass-card p-6 lg:col-span-7 space-y-5">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 mb-3">Ringkasan Muatan &amp; Biaya</h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <div class="summary-metric">
                                <div class="text-xs text-slate-600">Total DPP</div>
                                <div id="summary-total-dpp" class="text-base font-bold text-slate-900 tabular-nums mt-1">
                                    Rp 0,00
                                </div>
                            </div>
                            <div class="summary-metric">
                                <div class="text-xs text-slate-600">Total Berat</div>
                                <div id="summary-total-weight" class="text-base font-bold text-slate-900 tabular-nums mt-1">
                                    0,00 kg
                                </div>
                            </div>
                            <div class="summary-metric">
                                <div class="text-xs text-slate-600">Total Kubikasi</div>
                                <div id="summary-total-volume" class="text-base font-bold text-slate-900 tabular-nums mt-1">
                                    0,00 m3
                                </div>
                            </div>
                            <div class="summary-metric summary-metric-accent sm:col-span-2">
                                <div class="text-xs text-teal-800 font-medium">Total Biaya Ekspedisi</div>
                                <div id="summary-total-expedition" class="text-lg font-bold text-teal-800 tabular-nums mt-1">
                                    Rp 0,00
                                </div>
                            </div>
                            <div class="summary-metric summary-metric-accent">
                                <div class="text-xs text-teal-800 font-medium">Cost Ratio</div>
                                <div id="summary-cost-ratio" class="text-lg font-bold text-teal-800 tabular-nums mt-1">
                                    0,00%
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-slate-900 mb-2">Simulasi Perhitungan Ekspedisi</h3>
                        <div class="so-table-wrap">
                            <table class="so-table">
                                <thead>
                                    <tr>
                                        <th>Ekspedisi</th>
                                        <th class="text-right">Biaya KG</th>
                                        <th class="text-right">Biaya M3</th>
                                        <th class="text-center">Dasar</th>
                                        <th class="text-right">Biaya Terpilih</th>
                                    </tr>
                                </thead>
                                <tbody id="expedition-simulation-body"></tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('sales-orders.index') }}" class="btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn-primary">
                    Simpan Surat Pesanan
                </button>
            </div>
        </form>

        <template id="order-item-row-template">
            <tr class="order-item-row">
                <td class="text-center row-index tabular-nums text-slate-600 font-medium">1</td>
                <td class="col-product">
                    <select class="glass-input item-product-select" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->code }} — {{ $product->description }}
                            </option>
                        @endforeach
                    </select>
                </td>
                <td class="col-qty">
                    <input
                        type="number"
                        min="1"
                        step="1"
                        value="1"
                        required
                        class="glass-input item-qty-input tabular-nums text-right"
                    >
                </td>
                <td class="text-center">
                    <span class="unit-badge item-unit-badge">-</span>
                </td>
                <td class="text-right tabular-nums text-slate-700 item-carton-qty whitespace-nowrap">0,00 KRT</td>
                <td class="text-right tabular-nums text-slate-700 item-unit-price whitespace-nowrap">Rp 0,00</td>
                <td class="text-right tabular-nums font-semibold text-slate-900 item-subtotal-dpp whitespace-nowrap">Rp 0,00</td>
                <td class="text-right tabular-nums text-slate-700 item-subtotal-weight whitespace-nowrap">0,00</td>
                <td class="text-right tabular-nums text-slate-700 item-subtotal-volume whitespace-nowrap">0,00</td>
                <td class="text-center">
                    <button type="button" class="btn-danger-ghost remove-row-btn">
                        Hapus
                    </button>
                </td>
            </tr>
        </template>
    </div>
</x-app-layout>
