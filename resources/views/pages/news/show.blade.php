@extends('layouts.app')

@php
    $author = $post->author?->name ?: 'Humas Poliban';
    $image = \App\Support\Media::url($post->image) ?? 'https://placehold.co/1200x675/1e3a8a/ffffff?text=Poliban';
    $category = $post->category ?: 'Berita';
    $excerpt = $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags((string) $post->content), 180);
@endphp

@section('title', $post->title)
@section('meta_description', $excerpt)

@section('content')
    <section class="bg-navy text-white py-10 md:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-5">
                <ol class="flex flex-wrap items-center gap-2 text-sm text-slate-200">
                    <li><a href="{{ route('home') }}" class="hover:text-gold">Beranda</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('berita.index') }}" class="hover:text-gold">Berita</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-gold font-medium line-clamp-1 max-w-[240px] sm:max-w-md">{{ $post->title }}</li>
                </ol>
            </nav>

            <span class="inline-flex items-center px-3 py-1 rounded-full bg-gold-soft text-amber-800 text-xs font-semibold tracking-wide uppercase">
                {{ $category }}
            </span>
            <h1 class="mt-4 text-3xl md:text-5xl font-bold leading-tight max-w-4xl">{{ $post->title }}</h1>
            <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-slate-200">
                <span class="inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                    {{ $post->published_date }}
                </span>
                <span class="inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                    {{ $author }}
                </span>
            </div>
        </div>
    </section>

    <section class="py-12 md:py-16 bg-page">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <figure class="rounded-xl overflow-hidden shadow-md border border-slate-200 bg-white mb-8">
                <img src="{{ $image }}" alt="{{ $post->title }}" class="w-full aspect-video object-cover">
            </figure>

            <article class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 md:p-10">
                <p class="text-lg text-slate-700 leading-relaxed font-medium mb-6">{{ $excerpt }}</p>

                <div class="space-y-5 text-slate-700 leading-relaxed">
                    @foreach (preg_split('/\R{2,}/', trim((string) $post->content)) ?: [] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="mt-8 pt-6 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg border border-navy text-navy text-sm font-semibold hover:bg-navy hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                        Kembali ke daftar berita
                    </a>
                    <p class="text-sm text-slate-500">Dipublikasikan oleh {{ $author }}</p>
                </div>
            </article>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="py-12 md:py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-title eyebrow="Berita Terkait" title="Baca Juga" subtitle="Informasi dan kegiatan lain dari Politeknik Negeri Banjarmasin." />
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                    @foreach ($related as $item)
                        <x-news-card :post="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
