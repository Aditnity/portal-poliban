@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profil', 'active' => request()->routeIs('profil')],
        ['label' => 'Program Studi', 'route' => 'program-studi', 'active' => request()->routeIs('program-studi')],
        ['label' => 'Fasilitas', 'route' => 'fasilitas', 'active' => request()->routeIs('fasilitas')],
        ['label' => 'Berita', 'route' => 'berita.index', 'active' => request()->routeIs('berita.*')],
    ];
@endphp

<header class="bg-navy text-white sticky top-0 z-50 shadow-md" x-data="{ open: false }" @keydown.escape.window="open = false">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20 gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group min-w-0">
                <span class="w-11 h-11 rounded-lg bg-gold text-navy flex items-center justify-center font-bold text-lg shadow-sm flex-shrink-0" aria-hidden="true">P</span>
                <span class="leading-tight min-w-0">
                    <span class="block font-bold text-base sm:text-lg tracking-wide group-hover:text-gold transition-colors">POLIBAN</span>
                    <span class="block text-xs sm:text-sm text-slate-200 truncate">Politeknik Negeri Banjarmasin</span>
                </span>
            </a>

            <nav class="hidden lg:flex items-center gap-1" aria-label="Navigasi utama">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       @if ($item['active']) aria-current="page" @endif
                       class="px-4 py-2 rounded-md text-sm font-medium border-b-2 transition-colors {{ $item['active'] ? 'text-gold border-gold' : 'text-slate-100 border-transparent hover:text-gold hover:bg-white/5' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <button type="button"
                    class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-lg border border-white/20 text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-gold flex-shrink-0"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                    aria-controls="mobile-menu">
                <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="lg:hidden border-t border-white/10 bg-navy-dark" x-show="open" x-cloak x-transition>
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 py-3 space-y-1" aria-label="Navigasi mobile">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   @if ($item['active']) aria-current="page" @endif
                   class="block px-4 py-3 rounded-lg text-sm font-medium {{ $item['active'] ? 'text-gold bg-white/10 border-l-2 border-gold' : 'text-slate-100 hover:text-gold hover:bg-white/5' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
