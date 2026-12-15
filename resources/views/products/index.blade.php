<x-app-layout title="Master Data Produk">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Master Data Produk</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Daftar produk beserta satuan, isi per karton, berat, kubikasi, dan harga satuan.
                </p>
            </div>
            <a href="{{ route('products.create') }}" class="btn-primary shrink-0">
                + Tambah Produk
            </a>
        </div>

        <section class="glass-card p-6">
            <div class="so-table-wrap">
                <table class="so-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Satuan</th>
                            <th class="text-center">Kubikasi</th>
                            <th class="text-right">Isi / KRT</th>
                            <th class="text-right">Berat / KRT (kg)</th>
                            <th class="text-right">Vol / KRT (m3)</th>
                            <th class="text-right">Harga Satuan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td class="font-semibold text-slate-900 whitespace-nowrap">
                                    {{ $product->code }}
                                </td>
                                <td class="text-slate-800 font-medium">
                                    {{ $product->description }}
                                </td>
                                <td class="text-center">
                                    <span class="unit-badge">{{ $product->unit }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="unit-badge">{{ $product->cubic_unit }}</span>
                                </td>
                                <td class="text-right tabular-nums text-slate-700 whitespace-nowrap">
                                    {{ number_format($product->conversion, 0, ',', '.') }}
                                </td>
                                <td class="text-right tabular-nums text-slate-700 whitespace-nowrap">
                                    {{ rtrim(rtrim(number_format($product->weight_kg_per_carton, 3, ',', '.'), '0'), ',') }}
                                </td>
                                <td class="text-right tabular-nums text-slate-700 whitespace-nowrap">
                                    {{ rtrim(rtrim(number_format($product->volume_m3_per_carton, 4, ',', '.'), '0'), ',') }}
                                </td>
                                <td class="text-right tabular-nums font-semibold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($product->unit_price, 2, ',', '.') }}
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('products.edit', $product) }}" class="btn-secondary">
                                            Edit
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('products.destroy', $product) }}"
                                            class="confirm-delete-form"
                                            data-confirm="Hapus produk {{ $product->code }}?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger-ghost">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-slate-500 py-10">
                                    Belum ada data produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
