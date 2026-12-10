@props([
    'variant' => 'primary',
    'href' => null,
])

@php
    $classes = match ($variant) {
        'secondary' => 'bg-slate-200 text-slate-900 hover:bg-slate-300',
        'danger' => 'bg-rose-600 text-white hover:bg-rose-700',
        default => 'bg-blue-600 text-white hover:bg-blue-700',
    };

    $baseClasses = 'inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-offset-2';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->except('href')->merge(['class' => $baseClasses.' '.$classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="submit" {{ $attributes->merge(['class' => $baseClasses.' '.$classes]) }}>
        {{ $slot }}
    </button>
@endif