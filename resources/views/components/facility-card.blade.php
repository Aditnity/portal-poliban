@props(['facility'])

@php
    $image = \App\Support\Media::url($facility->image) ?? 'https://placehold.co/1200x675/1e3a8a/ffffff?text=Fasilitas';
@endphp

<article class="group bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col h-full">
    <div class="aspect-video overflow-hidden bg-slate-100">
        <img src="{{ $image }}" alt="{{ $facility->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
    </div>
    <div class="p-5 md:p-6 flex flex-col flex-1">
        <h3 class="text-lg md:text-xl font-semibold text-navy mb-2 leading-snug">{{ $facility->name }}</h3>
        <p class="text-sm text-slate-600 leading-relaxed">{{ $facility->description }}</p>
    </div>
</article>
