@php
    $navLinks = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Profil', 'route' => 'profil'],
        ['label' => 'Program Studi', 'route' => 'program-studi'],
        ['label' => 'Fasilitas', 'route' => 'fasilitas'],
        ['label' => 'Berita', 'route' => 'berita.index'],
    ];
@endphp

<footer class="bg-navy-dark text-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <div class="lg:col-span-1">
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-11 h-11 rounded-lg bg-gold text-navy flex items-center justify-center font-bold text-lg flex-shrink-0" aria-hidden="true">P</span>
                    <div>
                        <p class="font-bold text-white text-lg">POLIBAN</p>
                        <p class="text-sm text-slate-300">Politeknik Negeri Banjarmasin</p>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-slate-300">
                    Institusi pendidikan vokasi negeri yang berkomitmen menghasilkan lulusan profesional, inovatif, dan siap bersaing.
                </p>
            </div>

            <div>
                <h3 class="text-white font-semibold text-base mb-4">Navigasi</h3>
                <ul class="space-y-2.5">
                    @foreach ($navLinks as $link)
                        <li>
                            <a href="{{ route($link['route']) }}" class="text-sm text-slate-300 hover:text-gold inline-flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-gold/70" aria-hidden="true"></span>
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold text-base mb-4">Sistem Informasi</h3>
                <ul class="space-y-2.5">
                    @forelse ($siteLinks as $link)
                        <li>
                            <a href="{{ $link->url }}" class="text-sm text-slate-300 hover:text-gold inline-flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-gold/70" aria-hidden="true"></span>
                                {{ $link->label }}
                            </a>
                        </li>
                    @empty
                        <li class="text-sm text-slate-400">Belum ada tautan.</li>
                    @endforelse
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold text-base mb-4">Kontak</h3>
                <ul class="space-y-3 text-sm text-slate-300">
                    <li class="flex gap-3">
                        <span class="text-gold mt-0.5 flex-shrink-0" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                        </span>
                        <span>Jl. Brigjen H. Hasan Basri, Kayu Tangi, Banjarmasin, Kalimantan Selatan</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="text-gold mt-0.5 flex-shrink-0" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        </span>
                        <span>(0511) 3305052</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="text-gold mt-0.5 flex-shrink-0" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        </span>
                        <a href="mailto:info@poliban.ac.id" class="hover:text-gold">info@poliban.ac.id</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-slate-400 text-center sm:text-left">
            <p>&copy; {{ date('Y') }} Politeknik Negeri Banjarmasin. Hak cipta dilindungi.</p>
            <div class="flex items-center gap-4">
                <p>Portal Informasi Resmi Poliban</p>
                @guest
                    <a href="{{ route('login') }}" class="hover:text-gold">Masuk Admin</a>
                @else
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold">Dashboard Admin</a>
                @endguest
            </div>
        </div>
    </div>
</footer>
