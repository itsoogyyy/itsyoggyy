@props([
    'label',
    'name',
    'value' => null,
    'type' => 'text',
])

@php
    $inputId = $attributes->get('id', $name);
@endphp

<div class="space-y-1">
    <label for="{{ $inputId }}" class="block text-sm font-medium text-slate-700">
        {{ $label }}
    </label>

    <input
        id="{{ $inputId }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->except('id')->merge(['class' => 'block w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20']) }}
    >

    @error($name)
        <p class="text-sm text-rose-600">{{ $message }}</p>
    @enderror
</div>