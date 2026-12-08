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
        <header class="glass-nav sticky top-0 z-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-6">
                    <a href="{{ route('sales-orders.index') }}" class="text-base font-bold tracking-tight text-slate-900">
                        Sales Order &amp; Ekspedisi
                    </a>
                    <nav class="hidden sm:flex items-center gap-4 text-sm font-medium">
                        <a
                            href="{{ route('sales-orders.index') }}"
                            class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('sales-orders.index') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            Daftar Surat Pesanan
                        </a>
                        <a
                            href="{{ route('sales-orders.create') }}"
                            class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('sales-orders.create') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            Buat Surat Pesanan
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-4 text-sm">
                    <span class="text-slate-600 font-medium hidden sm:inline">
                        {{ Auth::user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-secondary">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if (session('status'))
                <div class="alert-status mb-6">
                    {{ session('status') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </body>
</html>
