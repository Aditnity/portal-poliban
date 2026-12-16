@props(['title', 'description' => null])

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div class="min-w-0">
        <h1 class="text-2xl md:text-3xl font-bold text-navy leading-tight">{{ $title }}</h1>
        @if ($description)
            <p class="text-sm text-slate-600 mt-1.5">{{ $description }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
            {{ $slot }}
        </div>
    @endif
</div>
