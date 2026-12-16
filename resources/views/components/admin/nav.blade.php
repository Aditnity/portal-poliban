@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin();

    $linkBase = 'flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors';
    $activeClass = 'bg-navy text-white shadow-sm';
    $inactiveClass = 'text-slate-700 hover:bg-slate-100';

    $postType = function (string $type) {
        if (! request()->routeIs('admin.posts.*')) {
            return false;
        }

        $post = request()->route('post');

        if ($post instanceof \App\Models\Post) {
            return $post->type === $type;
        }

        $queryType = request()->query('type');

        if (is_string($queryType)) {
            return $queryType === $type;
        }

        return request()->routeIs('admin.posts.create') && $type === \App\Models\Post::TYPE_BERITA;
    };
@endphp

<nav aria-label="Navigasi admin" class="space-y-5">
    <div>
        <p class="px-3 mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Utama</p>
        <a href="{{ route('admin.dashboard') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.dashboard') ? $activeClass : $inactiveClass }}">
            <span class="w-1.5 h-1.5 rounded-full bg-gold" aria-hidden="true"></span>
            Dashboard
        </a>
    </div>

    <div>
        <p class="px-3 mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Konten</p>
        <div class="space-y-1">
            <a href="{{ route('admin.posts.index', ['type' => 'berita']) }}" class="{{ $linkBase }} {{ $postType('berita') ? $activeClass : $inactiveClass }}">
                Berita
            </a>
            <a href="{{ route('admin.posts.index', ['type' => 'pengumuman']) }}" class="{{ $linkBase }} {{ $postType('pengumuman') ? $activeClass : $inactiveClass }}">
                Pengumuman
            </a>

            @if ($isAdmin)
                <a href="{{ route('admin.hero-slides.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.hero-slides.*') ? $activeClass : $inactiveClass }}">
                    Hero Slider
                </a>
                <a href="{{ route('admin.pages.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.pages.*') ? $activeClass : $inactiveClass }}">
                    Halaman
                </a>
                <a href="{{ route('admin.study-programs.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.study-programs.*') ? $activeClass : $inactiveClass }}">
                    Program Studi
                </a>
                <a href="{{ route('admin.facilities.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.facilities.*') ? $activeClass : $inactiveClass }}">
                    Fasilitas
                </a>
                <a href="{{ route('admin.testimonials.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.testimonials.*') ? $activeClass : $inactiveClass }}">
                    Testimoni
                </a>
                <a href="{{ route('admin.galleries.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.galleries.*') ? $activeClass : $inactiveClass }}">
                    Galeri Kegiatan
                </a>
                <a href="{{ route('admin.site-links.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.site-links.*') ? $activeClass : $inactiveClass }}">
                    Tautan
                </a>
            @endif
        </div>
    </div>

    @if ($isAdmin)
        <div>
            <p class="px-3 mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Administrasi</p>
            <a href="{{ route('admin.users.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.users.*') ? $activeClass : $inactiveClass }}">
                Pengguna
            </a>
        </div>
    @endif
</nav>
