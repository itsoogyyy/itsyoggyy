@props(['product'])

@if ($product->isLowStock())
    <span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full bg-rose-100 px-2 py-0.5 text-xs font-semibold text-rose-700']) }}>
        Low stock
    </span>
@endif