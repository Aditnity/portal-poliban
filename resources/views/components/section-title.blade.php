@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'align' => 'left',
    'light' => false,
])

@php
    $isCenter = $align === 'center';
    $alignment = $isCenter ? 'items-center text-center' : 'items-start text-left';
@endphp

<div {{ $attributes->merge(['class' => "flex flex-col gap-3 mb-8 md:mb-10 {$alignment}"]) }}>
    <span class="inline-flex items-center gap-2 text-sm font-semibold tracking-wide uppercase text-gold">
        <span class="w-8 h-0.5 bg-gold rounded-full" aria-hidden="true"></span>
        {{ $eyebrow ?? 'Poliban' }}
        @if ($isCenter)
            <span class="w-8 h-0.5 bg-gold rounded-full" aria-hidden="true"></span>
        @endif
    </span>
    <h2 class="text-2xl md:text-3xl font-bold leading-tight {{ $light ? 'text-white' : 'text-navy' }}">{{ $title }}</h2>
    @if ($subtitle)
        <p class="max-w-2xl text-base leading-relaxed {{ $isCenter ? 'mx-auto' : '' }} {{ $light ? 'text-slate-200' : 'text-slate-600' }}">{{ $subtitle }}</p>
    @endif
</div>
