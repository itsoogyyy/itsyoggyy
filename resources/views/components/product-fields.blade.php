@props(['product' => null])

<div class="grid gap-5 md:grid-cols-2">
    <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-5 md:col-span-2">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">Product identity</p>
        <div class="mt-4 grid gap-5 md:grid-cols-2">
            <x-input-field label="Product name" name="name" :value="$product?->name" placeholder="e.g. Engineering notebook" />
            <x-input-field label="SKU" name="sku" :value="$product?->sku" placeholder="e.g. NOTE-001" />
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">Inventory</p>
        <div class="mt-4">
            <x-input-field label="Quantity" name="quantity" type="number" :value="$product?->quantity" min="0" />
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">Pricing</p>
        <div class="mt-4">
            <x-input-field label="Price (₱)" name="price" type="number" :value="$product?->price" min="0" step="0.01" />
        </div>
    </div>
</div>
