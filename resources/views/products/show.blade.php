<x-layout title="{{ $product->name }}">
    <x-alert type="success" />

    <section class="mx-auto max-w-3xl rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">{{ $product->name }}</h1>
                <p class="mt-1 text-sm text-slate-600">Product details and inventory status.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-button variant="secondary" :href="route('products.edit', $product)">Edit</x-button>
                <x-delete-button :product="$product" />
            </div>
        </div>

        <dl class="mt-8 grid gap-4 sm:grid-cols-2">
            <div class="rounded-xl bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-600">SKU</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $product->sku }}</dd>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-600">Quantity</dt>
                <dd class="mt-1 flex items-center gap-2 text-base font-semibold text-slate-900">
                    <span>{{ $product->quantity }}</span>
                    <x-stock-badge :product="$product" />
                </dd>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-600">Price</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">
                    <x-peso :amount="$product->price" />
                </dd>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-600">Stock value</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">
                    <x-peso :amount="$product->stockValue()" />
                </dd>
            </div>
        </dl>

        <div class="mt-8">
            <x-button variant="secondary" href="{{ route('products.index') }}">Back to products</x-button>
        </div>
    </section>
</x-layout>
