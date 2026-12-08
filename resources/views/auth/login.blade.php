<x-guest-layout title="Login - Sales Order & Ekspedisi">
    <div class="login-split-shell">
        <section class="login-left-panel">
            <div class="login-left-inner">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2.5">
                        <span class="brand-mark">SO</span>
                        <div class="leading-tight">
                            <div class="text-sm font-bold text-slate-900">Sales Order</div>
                            <div class="text-xs text-slate-500">Logistik &amp; Ekspedisi</div>
                        </div>
                    </div>
                </div>

                <div class="my-auto py-10">
                    <p class="text-xs font-semibold uppercase tracking-widest text-teal-700">
                        Sistem Logistik / Masuk
                    </p>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
                        Masuk ke akun Anda.
                    </h1>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Gunakan akun operasional yang terdaftar untuk mencatat Surat Pesanan dan menghitung biaya ekspedisi.
                    </p>

                    @if ($errors->any())
                        <div class="alert-error mt-5">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Email Operasional
                            </label>
                            <div class="input-icon-wrap">
                                <svg class="input-leading-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    class="glass-input login-pill-input"
                                    placeholder="admin@example.com"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Kata Sandi
                            </label>
                            <div class="password-field-wrap input-icon-wrap">
                                <svg class="input-leading-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    class="glass-input login-pill-input"
                                    placeholder="Masukkan kata sandi"
                                >
                                <button
                                    type="button"
                                    id="toggle-password-btn"
                                    class="password-toggle-btn"
                                    aria-label="Tampilkan password"
                                >
                                    <svg class="w-4 h-4 icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg class="w-4 h-4 icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="pt-1">
                            <label for="remember_me" class="inline-flex items-center gap-2.5 text-sm text-slate-600 cursor-pointer">
                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    class="rounded border-slate-300 text-slate-900 focus:ring-slate-900"
                                >
                                <span>Ingat akun di perangkat ini</span>
                            </label>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="btn-primary login-submit-btn w-full">
                                <span>Masuk ke sistem</span>
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-500 pt-4 border-t border-slate-200/80">
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Sesi terautentikasi
                    </span>
                    <span>&copy; {{ now()->year }} Sales Order &amp; Ekspedisi</span>
                </div>
            </div>
        </section>

        <section class="login-right-panel">
            <div class="login-right-inner">
                <div class="flex items-center justify-between gap-4 text-xs font-semibold uppercase tracking-widest text-slate-500">
                    <span>Sales Order / Identity Control</span>
                    <span class="inline-flex items-center gap-2 text-teal-700">
                        <span class="status-dot"></span>
                        <span>System Operational</span>
                    </span>
                </div>

                <div class="my-auto py-12 max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-widest text-blue-800">
                        Distribusi &amp; Kalkulasi Logistik
                    </p>
                    <h2 class="mt-3 text-4xl xl:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight">
                        Kendali penuh kalkulasi pesanan &amp; ekspedisi.
                    </h2>
                    <p class="mt-4 text-base text-slate-600 leading-relaxed max-w-xl">
                        Catat Surat Pesanan pelanggan, konversi kuantitas ke karton, berat, dan kubikasi otomatis, serta hitung Cost Ratio pengiriman multi-ekspedisi dalam satu alur kerja yang presisi.
                    </p>

                    <div class="login-feature-grid mt-10">
                        <div class="login-feature-item">
                            <svg class="w-4 h-4 text-blue-700 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <div class="text-sm font-semibold text-slate-800">Konversi KRT presisi</div>
                        </div>
                        <div class="login-feature-item">
                            <svg class="w-4 h-4 text-blue-700 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <div class="text-sm font-semibold text-slate-800">Simulasi multi-ekspedisi</div>
                        </div>
                        <div class="login-feature-item">
                            <svg class="w-4 h-4 text-blue-700 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <div class="text-sm font-semibold text-slate-800">Perhitungan Cost Ratio</div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 text-xs text-slate-500 pt-4 border-t border-slate-300/60">
                    <svg class="w-4 h-4 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>Jaga kerahasiaan kata sandi akun operasional Anda dan pastikan rincian muatan terverifikasi sebelum disimpan.</span>
                </div>
            </div>
        </section>
    </div>
</x-guest-layout>
