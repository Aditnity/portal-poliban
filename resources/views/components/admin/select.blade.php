@props([
    'name',
    'label',
    'options' => [],
    'selected' => null,
    'required' => false,
    'help' => null,
])

@php
    $fieldId = 'field-'.str_replace(['[', ']'], ['-', ''], $name);
    $current = old($name, $selected);
@endphp

<div>
    <label for="{{ $fieldId }}" class="block text-sm font-medium text-slate-700 mb-1.5">
        {{ $label }}
        @if ($required)
            <span class="text-red-500" aria-hidden="true">*</span>
        @endif
    </label>
    <select id="{{ $fieldId }}"
            name="{{ $name }}"
            @if ($required) required @endif
            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20">
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $current === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @if ($help)
        <p class="text-xs text-slate-500 mt-1.5">{{ $help }}</p>
    @endif
    @error($name)
        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
    @enderror
</div>
