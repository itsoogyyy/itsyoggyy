@props([
    'label',
    'name',
    'value' => null,
    'type' => 'text',
])

@php
    $inputId = $attributes->get('id', $name);
    $hasError = $errors->has($name);
@endphp

<div class="space-y-1.5">
    <label for="{{ $inputId }}" class="block text-sm font-bold text-slate-700">
        {{ $label }}
    </label>

    <input
        id="{{ $inputId }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->except('id')->merge(['class' => 'block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-950 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-3 '.($hasError ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500/15')]) }}
    >

    @error($name)
        <p class="text-sm font-medium text-rose-600">{{ $message }}</p>
    @enderror
</div>