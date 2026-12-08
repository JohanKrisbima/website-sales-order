<x-app-layout title="Tambah Customer">
    <div class="max-w-2xl mx-auto space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Tambah Customer</h1>
                <p class="text-sm text-slate-600 mt-1">Tambahkan data customer baru ke master data.</p>
            </div>
            <a href="{{ route('customers.index') }}" class="btn-secondary shrink-0">Kembali</a>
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

        <form method="POST" action="{{ route('customers.store') }}" class="glass-card p-6 space-y-4">
            @csrf

            <div>
                <label for="code" class="block text-sm font-medium text-slate-700 mb-1">Kode Customer</label>
                <input id="code" type="text" name="code" value="{{ old('code') }}" required class="glass-input" placeholder="CUST-006">
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Customer</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required class="glass-input" placeholder="PT Contoh Sejahtera">
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Telepon</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" class="glass-input" placeholder="031-5550199">
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                <textarea id="address" name="address" rows="3" class="glass-input" placeholder="Alamat lengkap customer">{{ old('address') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('customers.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan Customer</button>
            </div>
        </form>
    </div>
</x-app-layout>
