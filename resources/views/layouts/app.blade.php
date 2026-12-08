<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Sales Order & Kalkulasi Ekspedisi' }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        {{ $scripts ?? '' }}
    </head>
    <body class="app-canvas antialiased">
        @php
            $userName = Auth::user()->name ?? 'Admin';
            $initials = collect(explode(' ', $userName))
                ->filter()
                ->take(2)
                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                ->implode('');
        @endphp

        <div id="app-shell" class="app-shell">
            <div id="sidebar-backdrop" class="sidebar-backdrop"></div>

            <aside class="app-sidebar" aria-label="Navigasi Utama">
                <div class="app-sidebar-header">
                    <a href="{{ route('sales-orders.index') }}" class="flex items-center gap-2.5 min-w-0">
                        <span class="brand-mark">SO</span>
                        <div class="sidebar-hide-when-collapsed min-w-0">
                            <div class="text-sm font-bold text-slate-900 truncate">Sales Order</div>
                            <div class="text-xs text-slate-500 truncate">Logistik &amp; Ekspedisi</div>
                        </div>
                    </a>

                    <button
                        type="button"
                        id="sidebar-collapse-toggle"
                        class="sidebar-collapse-btn"
                        aria-label="Kecilkan sidebar"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                </div>

                <div class="sidebar-search-wrap sidebar-hide-when-collapsed">
                    <svg class="sidebar-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                    </svg>
                    <input
                        id="sidebar-menu-search"
                        type="text"
                        class="sidebar-search-input"
                        placeholder="Cari menu"
                        aria-label="Cari menu"
                    >
                    <span class="sidebar-kbd">Ctrl K</span>
                </div>

                <nav class="sidebar-nav">
                    <div>
                        <div class="sidebar-section-title sidebar-hide-when-collapsed">Transaksi</div>
                        <div class="space-y-1">
                            <a
                                href="{{ route('sales-orders.index') }}"
                                class="sidebar-link {{ request()->routeIs('sales-orders.index', 'sales-orders.show') ? 'is-active' : '' }}"
                            >
                                <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span class="sidebar-hide-when-collapsed">Surat Pesanan</span>
                            </a>

                            <a
                                href="{{ route('sales-orders.create') }}"
                                class="sidebar-link {{ request()->routeIs('sales-orders.create') ? 'is-active' : '' }}"
                            >
                                <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                                <span class="sidebar-hide-when-collapsed">Buat Surat Pesanan</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <div class="sidebar-section-title sidebar-hide-when-collapsed">Master Data</div>
                        <div class="space-y-1">
                            <a
                                href="{{ route('customers.index') }}"
                                class="sidebar-link {{ request()->routeIs('customers.*') ? 'is-active' : '' }}"
                            >
                                <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="sidebar-hide-when-collapsed">Customer</span>
                            </a>

                            <a
                                href="{{ route('products.index') }}"
                                class="sidebar-link {{ request()->routeIs('products.*') ? 'is-active' : '' }}"
                            >
                                <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                <span class="sidebar-hide-when-collapsed">Produk</span>
                            </a>

                            <a
                                href="{{ route('expeditions.index') }}"
                                class="sidebar-link {{ request()->routeIs('expeditions.*') ? 'is-active' : '' }}"
                            >
                                <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1" />
                                </svg>
                                <span class="sidebar-hide-when-collapsed">Ekspedisi</span>
                            </a>
                        </div>
                    </div>
                </nav>

                <div class="app-sidebar-footer">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="sidebar-logout-btn">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span class="sidebar-hide-when-collapsed">Keluar</span>
                        </button>
                    </form>
                </div>
            </aside>

            <div class="app-content-wrap">
                <header class="app-topbar">
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            id="mobile-sidebar-toggle"
                            class="mobile-menu-btn"
                            aria-label="Buka menu"
                        >
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <div class="topbar-pills">
                            <span class="topbar-pill">
                                <span class="status-dot"></span>
                                <span>Sistem Sales Order</span>
                            </span>
                            <span class="topbar-pill tabular-nums hidden sm:inline-flex">
                                {{ now()->translatedFormat('l, d M Y') }}
                            </span>
                            <span id="topbar-live-clock" class="topbar-pill tabular-nums hidden md:inline-flex">
                                {{ now()->format('H:i:s') }} WIB
                            </span>
                        </div>
                    </div>

                    <div class="user-profile-chip">
                        <span class="user-avatar-badge">{{ $initials }}</span>
                        <div class="hidden sm:block leading-tight">
                            <div class="text-sm font-semibold text-slate-900">{{ $userName }}</div>
                            <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Admin</div>
                        </div>
                    </div>
                </header>

                <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    @if (session('status'))
                        <div class="alert-status mb-6">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert-error mb-6">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
