@props(['post'])

@php
    $image = \App\Support\Media::url($post->image) ?? 'https://placehold.co/1200x675/1e3a8a/ffffff?text=Poliban';
    $category = $post->category ?: 'Berita';
    $excerpt = $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags((string) $post->content), 140);
@endphp

<article class="group bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col h-full">
    <a href="{{ route('berita.show', $post->slug) }}" class="block overflow-hidden aspect-video bg-slate-100" tabindex="-1" aria-hidden="true">
        <img src="{{ $image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
    </a>
    <div class="p-5 md:p-6 flex flex-col flex-1">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-2 text-xs font-medium mb-3">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-gold-soft text-amber-700">{{ $category }}</span>
            <span class="text-slate-500">{{ $post->published_date }}</span>
        </div>
        <h3 class="text-lg md:text-xl font-semibold text-navy leading-snug mb-3">
            <a href="{{ route('berita.show', $post->slug) }}" class="hover:text-gold transition-colors">
                {{ $post->title }}
            </a>
        </h3>
        <p class="text-sm text-slate-600 leading-relaxed mb-5 flex-1">{{ $excerpt }}</p>
        <a href="{{ route('berita.show', $post->slug) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-navy hover:text-gold" aria-label="Baca selengkapnya: {{ $post->title }}">
            Baca selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>
</article>
