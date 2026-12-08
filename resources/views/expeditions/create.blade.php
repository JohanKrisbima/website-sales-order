<x-app-layout title="Tambah Ekspedisi">
    <div class="max-w-2xl mx-auto space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Tambah Ekspedisi</h1>
                <p class="text-sm text-slate-600 mt-1">Tambahkan ekspedisi baru. Isi minimal salah satu tarif (Kg atau m3).</p>
            </div>
            <a href="{{ route('expeditions.index') }}" class="btn-secondary shrink-0">Kembali</a>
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

        <form method="POST" action="{{ route('expeditions.store') }}" class="glass-card p-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Ekspedisi</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required class="glass-input" placeholder="PT EKSPEDISI NUSANTARA">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="rate_per_kg" class="block text-sm font-medium text-slate-700 mb-1">Tarif per Kg (Rp, opsional)</label>
                    <input id="rate_per_kg" type="number" step="0.01" min="0" name="rate_per_kg" value="{{ old('rate_per_kg') }}" class="glass-input tabular-nums" placeholder="Kosongkan jika tidak ada">
                </div>
                <div>
                    <label for="rate_per_m3" class="block text-sm font-medium text-slate-700 mb-1">Tarif per m3 (Rp, opsional)</label>
                    <input id="rate_per_m3" type="number" step="0.01" min="0" name="rate_per_m3" value="{{ old('rate_per_m3') }}" class="glass-input tabular-nums" placeholder="Kosongkan jika tidak ada">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('expeditions.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan Ekspedisi</button>
            </div>
        </form>
    </div>
</x-app-layout>
