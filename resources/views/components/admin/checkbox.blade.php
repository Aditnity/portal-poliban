@props([
    'name',
    'label',
    'checked' => false,
    'help' => null,
])

@php
    $fieldId = 'field-'.str_replace(['[', ']'], ['-', ''], $name);
@endphp

<div>
    <input type="hidden" name="{{ $name }}" value="0">
    <label for="{{ $fieldId }}" class="inline-flex items-start gap-2.5 cursor-pointer">
        <input id="{{ $fieldId }}"
               type="checkbox"
               name="{{ $name }}"
               value="1"
               @checked((bool) old($name, $checked))
               class="mt-0.5 h-4 w-4 rounded border-slate-300 text-navy focus:ring-navy/30">
        <span>
            <span class="block text-sm font-medium text-slate-700">{{ $label }}</span>
            @if ($help)
                <span class="block text-xs text-slate-500 mt-0.5">{{ $help }}</span>
            @endif
        </span>
    </label>
    @error($name)
        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
    @enderror
</div>
