<x-app-layout title="Edit Produk">
    <div class="max-w-2xl mx-auto space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Edit Produk</h1>
                <p class="text-sm text-slate-600 mt-1">Perbarui parameter produk {{ $product->code }}.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn-secondary shrink-0">Kembali</a>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('products.update', $product) }}" class="glass-card p-6 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="code" class="block text-sm font-medium text-slate-700 mb-1">Kode Produk</label>
                    <input id="code" type="text" name="code" value="{{ old('code', $product->code) }}" required class="glass-input">
                </div>
                <div>
                    <label for="unit_price" class="block text-sm font-medium text-slate-700 mb-1">Harga Satuan (Rp)</label>
                    <input id="unit_price" type="number" step="0.01" min="0" name="unit_price" value="{{ old('unit_price', $product->unit_price) }}" required class="glass-input tabular-nums">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Produk</label>
                <input id="description" type="text" name="description" value="{{ old('description', $product->description) }}" required class="glass-input">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="unit" class="block text-sm font-medium text-slate-700 mb-1">Satuan Terkecil</label>
                    <select id="unit" name="unit" required class="glass-input">
                        <option value="BTL" @selected(old('unit', $product->unit) === 'BTL')>BTL</option>
                        <option value="DOS" @selected(old('unit', $product->unit) === 'DOS')>DOS</option>
                    </select>
                </div>
                <div>
                    <label for="cubic_unit" class="block text-sm font-medium text-slate-700 mb-1">Satuan Kubikasi</label>
                    <input id="cubic_unit" type="text" name="cubic_unit" value="{{ old('cubic_unit', $product->cubic_unit) }}" required class="glass-input">
                </div>
                <div>
                    <label for="conversion" class="block text-sm font-medium text-slate-700 mb-1">Konversi (Isi / KRT)</label>
                    <input id="conversion" type="number" min="1" step="1" name="conversion" value="{{ old('conversion', $product->conversion) }}" required class="glass-input tabular-nums">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="weight_kg_per_carton" class="block text-sm font-medium text-slate-700 mb-1">Berat per Karton (kg)</label>
                    <input id="weight_kg_per_carton" type="number" step="0.001" min="0" name="weight_kg_per_carton" value="{{ old('weight_kg_per_carton', $product->weight_kg_per_carton) }}" required class="glass-input tabular-nums">
                </div>
                <div>
                    <label for="volume_m3_per_carton" class="block text-sm font-medium text-slate-700 mb-1">Volume per Karton (m3)</label>
                    <input id="volume_m3_per_carton" type="number" step="0.0001" min="0" name="volume_m3_per_carton" value="{{ old('volume_m3_per_carton', $product->volume_m3_per_carton) }}" required class="glass-input tabular-nums">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('products.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-app-layout>
