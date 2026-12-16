<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1E3A8A">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') - Portal Poliban</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-page text-slate-900" x-data="{ menuOpen: false }">
    <header class="bg-navy text-white sticky top-0 z-40 shadow-md">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                    <span class="w-9 h-9 rounded-lg bg-gold text-navy flex items-center justify-center font-bold text-base flex-shrink-0" aria-hidden="true">P</span>
                    <span class="leading-tight min-w-0">
                        <span class="block font-bold text-sm sm:text-base tracking-wide">POLIBAN Admin</span>
                        <span class="block text-[11px] sm:text-xs text-slate-300 truncate">Panel Pengelolaan Konten</span>
                    </span>
                </a>

                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('home') }}" class="text-sm text-slate-200 hover:text-gold transition-colors">Lihat Situs</a>
                    <div class="text-right leading-tight">
                        <p class="text-sm font-semibold text-white max-w-[180px] truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-300 capitalize">{{ auth()->user()->role }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-lg border border-white/25 text-sm font-medium text-white hover:bg-white/10 transition-colors">
                            Keluar
                        </button>
                    </form>
                </div>

                <button type="button"
                        class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-white/20 text-white hover:bg-white/10"
                        @click="menuOpen = !menuOpen"
                        :aria-expanded="menuOpen.toString()"
                        aria-label="Buka menu navigasi admin"
                        aria-controls="admin-mobile-menu">
                    <svg x-show="!menuOpen" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="menuOpen" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="admin-mobile-menu" class="md:hidden border-t border-white/10 bg-navy-dark" x-show="menuOpen" x-cloak x-transition>
            <div class="max-w-[1600px] mx-auto px-4 py-4 space-y-4">
                <div class="bg-white rounded-xl p-3">
                    <x-admin.nav />
                </div>
                <div class="flex flex-col gap-2 border-t border-white/10 pt-4">
                    <p class="text-sm text-slate-200">Masuk sebagai <span class="font-semibold text-white">{{ auth()->user()->name }}</span> ({{ auth()->user()->role }})</p>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-white/25 text-sm font-medium text-white hover:bg-white/10">
                            Lihat Situs
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-4 py-2.5 rounded-lg bg-gold text-navy text-sm font-semibold hover:bg-amber-400">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
        <div class="flex gap-6 items-start">
            <aside class="hidden lg:block w-64 flex-shrink-0">
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-3 sticky top-24">
                    <x-admin.nav />
                </div>
            </aside>

            <main class="flex-1 min-w-0">
                @if (session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
