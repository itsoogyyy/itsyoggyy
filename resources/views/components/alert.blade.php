@props(['type' => 'success'])

@php
    $classes = match ($type) {
        'danger' => 'border-rose-200 bg-rose-50 text-rose-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        default => 'border-emerald-200 bg-emerald-50 text-emerald-800',
    };
@endphp

@if (session('success'))
    <div role="status" {{ $attributes->merge(['class' => 'mb-6 flex items-start gap-3 rounded-xl border px-4 py-3 text-sm font-semibold '.$classes]) }}>
        <span aria-hidden="true" class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-current/10">✓</span>
        <span>{{ session('success') }}</span>
    </div>
@endif