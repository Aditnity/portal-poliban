@props([
    'name',
    'label',
    'current' => null,
    'removeField' => null,
    'required' => false,
    'help' => null,
])

@php
    $fieldId = 'field-'.str_replace(['[', ']'], ['-', ''], $name);
@endphp

<div>
    <label for="{{ $fieldId }}" class="block text-sm font-medium text-slate-700 mb-1.5">
        {{ $label }}
        @if ($required)
            <span class="text-red-500" aria-hidden="true">*</span>
        @endif
    </label>

    @if ($current)
        <div class="mb-3">
            <img src="{{ $current }}" alt="Pratinjau {{ $label }}" class="h-24 w-40 rounded-lg border border-slate-200 object-cover bg-slate-100">
        </div>
    @endif

    <input id="{{ $fieldId }}"
           type="file"
           name="{{ $name }}"
           accept="image/jpeg,image/png,image/webp"
           @if ($required) required @endif
           class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-navy file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-navy-dark file:cursor-pointer">

    @if ($help)
        <p class="text-xs text-slate-500 mt-1.5">{{ $help }}</p>
    @endif
    @error($name)
        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
    @enderror

    @if ($removeField && $current)
        <div class="mt-2.5">
            <input type="hidden" name="{{ $removeField }}" value="0">
            <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                <input type="checkbox" name="{{ $removeField }}" value="1" @checked((bool) old($removeField, false)) class="h-4 w-4 rounded border-slate-300 text-red-600 focus:ring-red-500/30">
                Hapus gambar saat ini
            </label>
        </div>
    @endif
</div>
