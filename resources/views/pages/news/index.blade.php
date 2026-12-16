@extends('layouts.app')

@section('title', 'Berita')
@section('meta_description', 'Berita, kegiatan, prestasi, dan informasi terbaru dari Politeknik Negeri Banjarmasin.')

@section('content')
    <section class="bg-navy text-white py-14 md:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-5">
                <ol class="flex flex-wrap items-center gap-2 text-sm text-slate-200">
                    <li><a href="{{ route('home') }}" class="hover:text-gold">Beranda</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-gold font-medium">Berita</li>
                </ol>
            </nav>
            <p class="inline-flex items-center gap-2 text-gold font-semibold tracking-wide uppercase text-sm mb-4">
                <span class="w-8 h-0.5 bg-gold rounded-full" aria-hidden="true"></span>
                Informasi Kampus
            </p>
            <h1 class="text-3xl md:text-5xl font-bold leading-tight mb-4">Berita dan Kegiatan Kampus</h1>
            <p class="text-slate-100 text-base md:text-lg max-w-3xl leading-relaxed">
                Ikuti kabar terbaru seputar kegiatan akademik, prestasi mahasiswa, kemitraan industri, dan informasi resmi Politeknik Negeri Banjarmasin.
            </p>
        </div>
    </section>

    <section class="py-12 md:py-16 bg-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('berita.index') }}" role="search" class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 md:p-5 mb-8">
                <label for="news-search" class="sr-only">Cari berita</label>
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                        </span>
                        <input id="news-search"
                               type="search"
                               name="q"
                               value="{{ $search }}"
                               placeholder="Cari judul, kategori, atau kata kunci berita..."
                               class="w-full rounded-lg border border-slate-300 bg-page py-3 pl-11 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                            Cari
                        </button>
                        @if ($search !== '')
                            <a href="{{ route('berita.index') }}" class="inline-flex items-center justify-center px-4 py-3 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
                <p class="text-sm text-slate-600">
                    @if ($search !== '')
                        Menampilkan <span class="font-semibold text-navy">{{ $posts->total() }}</span> berita untuk pencarian
                        <span class="font-semibold text-navy">“{{ $search }}”</span>.
                    @else
                        Menampilkan <span class="font-semibold text-navy">{{ $posts->total() }}</span> berita terbaru.
                    @endif
                </p>
                @if ($posts->hasPages())
                    <p class="text-sm text-slate-500">Halaman {{ $posts->currentPage() }} dari {{ $posts->lastPage() }}</p>
                @endif
            </div>

            @if ($posts->isEmpty())
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8 md:p-12 text-center">
                    <div class="w-14 h-14 rounded-full bg-gold-soft text-amber-700 flex items-center justify-center mx-auto mb-4" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    </div>
                    <h2 class="text-xl font-bold text-navy mb-2">Berita tidak ditemukan</h2>
                    <p class="text-slate-600 max-w-md mx-auto mb-6">
                        Tidak ada berita yang sesuai dengan kata kunci “{{ $search }}”. Coba gunakan kata kunci lain atau kembali ke daftar berita.
                    </p>
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center px-5 py-3 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
                        Lihat semua berita
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                    @foreach ($posts as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>

                <div class="mt-10">
                    <x-pagination :paginator="$posts" />
                </div>
            @endif
        </div>
    </section>
@endsection
