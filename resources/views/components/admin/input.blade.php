@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'help' => null,
    'placeholder' => null,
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
    <input id="{{ $fieldId }}"
           name="{{ $name }}"
           type="{{ $type }}"
           value="{{ old($name, $value) }}"
           @if ($required) required @endif
           @if ($placeholder) placeholder="{{ $placeholder }}" @endif
           {{ $attributes->merge(['class' => 'w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20']) }}>
    @if ($help)
        <p class="text-xs text-slate-500 mt-1.5">{{ $help }}</p>
    @endif
    @error($name)
        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
    @enderror
</div>
