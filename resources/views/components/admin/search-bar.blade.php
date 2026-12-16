@props([
    'action',
    'value' => '',
    'placeholder' => 'Cari data...',
    'resetUrl' => null,
])

@php
    $reset = $resetUrl ?? $action;
@endphp

<form method="GET" action="{{ $action }}" role="search" class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-5">
    {{ $slot }}
    <div class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1 min-w-0">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
            </span>
            <label for="admin-search" class="sr-only">Cari</label>
            <input id="admin-search"
                   type="search"
                   name="q"
                   value="{{ $value }}"
                   placeholder="{{ $placeholder }}"
                   class="w-full rounded-lg border border-slate-300 bg-page py-2.5 pl-11 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
                Cari
            </button>
            @if ($value !== '')
                <a href="{{ $reset }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
                    Reset
                </a>
            @endif
        </div>
    </div>
</form>
