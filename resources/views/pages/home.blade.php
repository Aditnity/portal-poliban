@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Portal resmi Politeknik Negeri Banjarmasin. Informasi profil, program studi, fasilitas, berita, dan pengumuman kampus.')

@section('content')
    {{-- Hero Slider --}}
    <section class="relative bg-navy-dark text-white overflow-hidden"
             aria-roledescription="carousel"
             aria-label="Sorotan utama Politeknik Negeri Banjarmasin"
             x-data="{
                 active: 0,
                 slides: @js($slides),
                 timer: null,
                 reduceMotion: false,
                 init() {
                     this.reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                     this.start();
                 },
                 start() {
                     if (this.reduceMotion || this.timer || this.slides.length < 2) return;
                     this.timer = setInterval(() => this.next(), 6000);
                 },
                 stop() {
                     if (this.timer) {
                         clearInterval(this.timer);
                         this.timer = null;
                     }
                 },
                 go(index) {
                     this.active = index;
                     this.stop();
                     this.start();
                 },
                 next() {
                     this.active = (this.active + 1) % this.slides.length;
                 },
                 prev() {
                     this.active = (this.active - 1 + this.slides.length) % this.slides.length;
                 },
                 destroy() {
                     this.stop();
                 }
             }"
             @mouseenter="stop()"
             @mouseleave="start()"
             @focusin="stop()"
             @focusout="start()">
        <div class="grid min-h-[420px] md:min-h-[520px]">
            @if (count($slides) === 0)
                <div class="relative col-start-1 row-start-1 flex items-center bg-navy-dark">
                    <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 pb-24 md:py-20 md:pb-28">
                        <div class="max-w-2xl">
                            <p class="inline-flex items-center gap-2 text-gold font-semibold tracking-wide uppercase text-sm mb-4">
                                <span class="w-8 h-0.5 bg-gold rounded-full" aria-hidden="true"></span>
                                <span>Portal Resmi Poliban</span>
                            </p>
                            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold leading-tight mb-5">Selamat Datang di Politeknik Negeri Banjarmasin</h1>
                            <p class="text-base md:text-lg text-slate-100 leading-relaxed mb-8 max-w-xl">Informasi profil, program studi, fasilitas, berita, dan kegiatan kampus.</p>
                        </div>
                    </div>
                </div>
            @endif
            <template x-for="(slide, index) in slides" :key="index">
                <div class="relative col-start-1 row-start-1 flex items-center transition-opacity duration-700"
                     :class="active === index ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'"
                     role="group"
                     aria-roledescription="slide"
                     :aria-label="'Slide ' + (index + 1) + ' dari ' + slides.length"
                     :aria-hidden="active === index ? 'false' : 'true'"
                     :inert="active === index ? null : ''">
                    <img :src="slide.image" :alt="slide.title" class="absolute inset-0 w-full h-full object-cover" :loading="index === 0 ? 'eager' : 'lazy'">
                    <div class="absolute inset-0 bg-gradient-to-r from-navy-dark/95 via-navy/80 to-navy/35" aria-hidden="true"></div>
                    <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 pb-24 md:py-20 md:pb-28">
                        <div class="max-w-2xl">
                            <p class="inline-flex items-center gap-2 text-gold font-semibold tracking-wide uppercase text-sm mb-4">
                                <span class="w-8 h-0.5 bg-gold rounded-full" aria-hidden="true"></span>
                                <span x-text="slide.eyebrow"></span>
                            </p>
                            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold leading-tight mb-5" x-text="slide.title"></h1>
                            <p class="text-base md:text-lg text-slate-100 leading-relaxed mb-8 max-w-xl" x-text="slide.description"></p>
                            <div class="flex flex-wrap gap-3">
                                <a :href="slide.button_url" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-gold text-navy font-semibold hover:bg-amber-400 transition-colors">
                                    <span x-text="slide.button_text"></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                </a>
                                <a href="{{ route('profil') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg border border-white/40 text-white font-semibold hover:bg-white/10 transition-colors">
                                    Tentang Poliban
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <div class="absolute inset-x-0 bottom-0 z-20 pointer-events-none" @if (count($slides) === 0) hidden @endif>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-5 md:pb-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2 pointer-events-auto">
                    <template x-for="(slide, index) in slides" :key="'dot-' + index">
                        <button type="button"
                                @click="go(index)"
                                :aria-label="'Ke slide ' + (index + 1)"
                                :aria-current="active === index ? 'true' : 'false'"
                                class="h-2.5 rounded-full transition-all duration-300"
                                :class="active === index ? 'w-8 bg-gold' : 'w-2.5 bg-white/60 hover:bg-white'"></button>
                    </template>
                </div>

                <div class="flex items-center gap-2 pointer-events-auto">
                    <button type="button" @click="prev()" aria-label="Slide sebelumnya" class="w-10 h-10 rounded-full bg-black/25 hover:bg-black/45 border border-white/30 text-white flex items-center justify-center backdrop-blur-sm transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
                    </button>
                    <button type="button" @click="next()" aria-label="Slide berikutnya" class="w-10 h-10 rounded-full bg-black/25 hover:bg-black/45 border border-white/30 text-white flex items-center justify-center backdrop-blur-sm transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Pimpinan --}}
    @if ($sambutan)
        <section class="py-12 md:py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-center">
                    <div class="relative">
                        <div class="absolute -top-4 -left-4 w-28 h-28 bg-gold/15 rounded-xl hidden sm:block" aria-hidden="true"></div>
                        <div class="absolute -bottom-4 -right-4 w-28 h-28 bg-navy/10 rounded-xl hidden sm:block" aria-hidden="true"></div>
                        <img src="{{ $sambutan['foto'] }}" alt="Foto {{ $sambutan['nama'] }}, {{ $sambutan['jabatan'] }}" class="relative rounded-xl shadow-md w-full h-[340px] sm:h-[420px] object-cover object-top" loading="lazy">
                    </div>
                    <div>
                        <x-section-title eyebrow="Sambutan Pimpinan" title="Mewujudkan Pendidikan Vokasi yang Berdampak" />
                        @if ($sambutan['kutipan'] !== '')
                            <p class="text-gold font-semibold mb-4 italic">“{{ $sambutan['kutipan'] }}”</p>
                        @endif
                        <div class="space-y-4 text-slate-600 leading-relaxed">
                            @foreach ($sambutan['isi'] as $paragraf)
                                <p>{{ $paragraf }}</p>
                            @endforeach
                        </div>
                        <div class="mt-8 pt-6 border-t border-slate-200">
                            <p class="font-semibold text-navy text-lg">{{ $sambutan['nama'] }}</p>
                            <p class="text-slate-500">{{ $sambutan['jabatan'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Berita Terbaru --}}
    <section class="py-12 md:py-16 bg-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 md:gap-6">
                <x-section-title eyebrow="Berita Terbaru" title="Kabar dan Kegiatan Kampus" subtitle="Informasi terbaru seputar kegiatan, prestasi, dan pengumuman dari Politeknik Negeri Banjarmasin." class="mb-0" />
                <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-navy hover:text-gold self-start md:self-auto md:mb-2 flex-shrink-0">
                    Lihat semua berita
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 mt-8 md:mt-10">
                @forelse ($berita as $post)
                    <x-news-card :post="$post" />
                @empty
                    <p class="col-span-full text-center text-slate-500 py-8">Belum ada berita yang dipublikasikan.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Pengumuman --}}
    <section class="py-12 md:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <div class="lg:col-span-1">
                    <x-section-title eyebrow="Pengumuman" title="Informasi Penting untuk Civitas Akademika" subtitle="Pantau pengumuman resmi terkait kegiatan akademik dan layanan kampus." />
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-navy text-white font-semibold hover:bg-navy-dark transition-colors">
                        Lihat informasi lainnya
                    </a>
                </div>
                <div class="lg:col-span-2 space-y-4">
                    @forelse ($pengumuman as $item)
                        <a href="{{ route('berita.show', $item->slug) }}" class="flex gap-4 md:gap-5 p-5 rounded-xl border border-slate-200 bg-page hover:border-gold/50 transition-colors">
                            <div class="flex-shrink-0 w-12 h-12 md:w-14 md:h-14 rounded-lg bg-navy text-white flex items-center justify-center" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.467a23.849 23.849 0 010 3.467m0-3.467a23.849 23.849 0 000 3.467" /></svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold tracking-wide uppercase text-gold mb-1">{{ $item->published_date }}</p>
                                <h3 class="font-semibold text-navy text-base md:text-lg mb-1">{{ $item->title }}</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $item->excerpt }}</p>
                            </div>
                        </a>
                    @empty
                        <p class="text-center text-slate-500 py-8">Belum ada pengumuman.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section class="py-12 md:py-16 bg-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 md:gap-6">
                <x-section-title eyebrow="Program Studi" title="Pilih Jalur Keahlian Masa Depan" subtitle="Program pendidikan vokasi yang dirancang untuk membekali mahasiswa dengan kompetensi terapan dan kesiapan kerja." class="mb-0" />
                <a href="{{ route('program-studi') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-navy hover:text-gold self-start md:self-auto md:mb-2 flex-shrink-0">
                    Lihat semua program studi
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 mt-8 md:mt-10">
                @foreach ($programs as $program)
                    <x-program-card :program="$program" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section class="py-12 md:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 md:gap-6">
                <x-section-title eyebrow="Fasilitas" title="Sarana Belajar yang Mendukung Praktik" subtitle="Lingkungan belajar yang lengkap untuk menghadirkan pengalaman praktik yang relevan dengan dunia industri." class="mb-0" />
                <a href="{{ route('fasilitas') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-navy hover:text-gold self-start md:self-auto md:mb-2 flex-shrink-0">
                    Lihat semua fasilitas
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 mt-8 md:mt-10">
                @foreach ($facilities as $facility)
                    <x-facility-card :facility="$facility" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Galeri Kegiatan --}}
    <section class="py-12 md:py-16 bg-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-title eyebrow="Galeri Kegiatan" title="Momen dan Aktivitas Kampus" subtitle="Dokumentasi berbagai kegiatan akademik, kemahasiswaan, dan kemitraan di Politeknik Negeri Banjarmasin." align="center" />
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6">
                @forelse ($galeri as $item)
                    <figure class="group bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                        <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                            <img src="{{ \App\Support\Media::url($item->image) ?? 'https://placehold.co/900x675/1e3a8a/ffffff?text=Galeri' }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                        </div>
                        <figcaption class="p-5">
                            @if ($item->category)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-gold-soft text-amber-700 text-xs font-medium mb-2">{{ $item->category }}</span>
                            @endif
                            <p class="font-semibold text-navy leading-snug">{{ $item->title }}</p>
                        </figcaption>
                    </figure>
                @empty
                    <p class="col-span-full text-center text-slate-500 py-8">Belum ada dokumentasi galeri.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="py-12 md:py-16 bg-navy text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-title eyebrow="Testimoni" title="Apa Kata Mereka Tentang Poliban" subtitle="Pengalaman alumni, mahasiswa, dan mitra yang telah berkolaborasi dengan Politeknik Negeri Banjarmasin." align="center" light="true" />
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                @forelse ($testimoni as $item)
                    <figure class="bg-white/5 border border-white/10 rounded-xl p-6 md:p-7 backdrop-blur-sm">
                        <div class="text-gold mb-4" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                        </div>
                        <blockquote class="text-slate-100 leading-relaxed mb-6">“{{ $item->quote }}”</blockquote>
                        <figcaption class="flex items-center gap-4">
                            <img src="{{ \App\Support\Media::url($item->photo) ?? 'https://placehold.co/300x300/1e3a8a/ffffff?text='.urlencode(substr($item->name, 0, 1)) }}" alt="Foto {{ $item->name }}" class="w-12 h-12 rounded-full object-cover border-2 border-gold/60 flex-shrink-0" loading="lazy">
                            <div>
                                <p class="font-semibold text-white">{{ $item->name }}</p>
                                <p class="text-sm text-slate-300">{{ $item->role }}</p>
                            </div>
                        </figcaption>
                    </figure>
                @empty
                    <p class="col-span-full text-center text-slate-300 py-8">Belum ada testimoni.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- CTA / Tautan Cepat --}}
    <section class="py-12 md:py-16 bg-gold-soft">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl border border-amber-100 shadow-sm p-7 md:p-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div>
                    <p class="text-gold font-semibold uppercase tracking-wide text-sm mb-2">Portal Resmi Poliban</p>
                    <h2 class="text-2xl md:text-3xl font-bold text-navy mb-3">Kenali lebih dekat Politeknik Negeri Banjarmasin</h2>
                    <p class="text-slate-600 max-w-2xl leading-relaxed">Temukan informasi program studi, fasilitas kampus, dan berbagai kegiatan terbaru yang mendukung perjalanan akademik Anda.</p>
                </div>
                <div class="flex flex-wrap gap-3 flex-shrink-0">
                    <a href="{{ route('program-studi') }}" class="inline-flex items-center px-6 py-3 rounded-lg bg-navy text-white font-semibold hover:bg-navy-dark transition-colors">Program Studi</a>
                    <a href="{{ route('fasilitas') }}" class="inline-flex items-center px-6 py-3 rounded-lg border border-navy text-navy font-semibold hover:bg-navy hover:text-white transition-colors">Lihat Fasilitas</a>
                </div>
            </div>
        </div>
    </section>
@endsection
