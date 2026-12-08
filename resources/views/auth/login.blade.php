<x-guest-layout title="Login - Sales Order & Ekspedisi">
    <div class="w-full max-w-md glass-card p-8">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-700">
                Sistem Operasional Logistik
            </p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">
                Masuk ke Aplikasi
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Gunakan akun operasional Anda untuk mencatat Surat Pesanan.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert-error mb-5">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
                    Email
                </label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="glass-input"
                    placeholder="admin@example.com"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
                    Password
                </label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="glass-input"
                    placeholder="Masukkan password"
                >
            </div>

            <div class="flex items-center justify-between pt-1">
                <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="rounded border-slate-300 text-slate-900 focus:ring-slate-900"
                    >
                    <span>Ingat saya</span>
                </label>
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-primary w-full">
                    Masuk
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
