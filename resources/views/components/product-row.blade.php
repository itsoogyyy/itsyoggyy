@props(['product'])

<tr class="group transition-colors hover:bg-slate-50/70">
    <td class="px-6 py-5">
        <a href="{{ route('products.show', $product) }}" class="font-medium text-slate-900 transition-colors group-hover:text-blue-700">
            {{ $product->name }}
        </a>
    </td>
    <td class="px-6 py-5 font-mono text-xs text-slate-500">
        {{ $product->sku }}
    </td>
    <td class="px-6 py-5 text-slate-700">
        <div class="flex items-center gap-2">
            <span>{{ $product->quantity }}</span>
            <x-stock-badge :product="$product" />
        </div>
    </td>
    <td class="px-6 py-5 font-medium text-slate-900">
        <x-peso :amount="$product->price" />
    </td>
    <td class="px-6 py-5">
        <div class="flex flex-wrap items-center gap-2">
            <x-button variant="secondary" :href="route('products.edit', $product)">Edit</x-button>
            <x-delete-button :product="$product" />
        </div>
    </td>
</tr>