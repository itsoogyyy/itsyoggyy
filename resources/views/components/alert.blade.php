@props(['type' => 'success'])

@php
    $classes = match ($type) {
        'danger' => 'border-rose-200 bg-rose-50 text-rose-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        default => 'border-emerald-200 bg-emerald-50 text-emerald-800',
    };
@endphp

@if (session('success'))
    <div {{ $attributes->merge(['class' => 'mb-6 rounded-lg border px-4 py-3 text-sm '.$classes]) }}>
        {{ session('success') }}
    </div>
@endif