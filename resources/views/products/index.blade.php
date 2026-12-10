<x-layout title="Products">
    <x-alert type="success" />

    <section class="space-y-8">
        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-600">Inventory overview</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Your supplies, at a glance.</h1>
                <p class="mt-3 text-sm leading-6 text-slate-600">A focused view of every product moving through your campus inventory.</p>
            </div>

            <x-button href="{{ route('products.create') }}">Add Product <span aria-hidden="true" class="ml-2 text-lg leading-none">+</span></x-button>
        </div>

        <div class="grid gap-4 rounded-3xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-3 sm:p-5">
            <div class="flex items-center gap-3 rounded-2xl bg-slate-950 px-4 py-3 text-white">
                <p class="text-2xl font-semibold tracking-tight">{{ $products->count() }}</p>
                <div>
                    <p class="text-sm font-medium">Total products</p>
                    <p class="text-xs text-slate-400">Active lines</p>
                </div>
            </div>
            <div class="flex items-center gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3">
                <p class="text-2xl font-semibold tracking-tight text-amber-950">{{ $lowStockCount }}</p>
                <div>
                    <p class="text-sm font-medium text-amber-900">Low stock</p>
                    <p class="text-xs text-amber-700/70">Need attention</p>
                </div>
            </div>
            <div class="flex items-center gap-3 rounded-2xl border border-blue-100 bg-blue-50 px-4 py-3">
                <p class="text-xl font-semibold tracking-tight text-blue-950"><x-peso :amount="$totalStockValue" /></p>
                <div>
                    <p class="text-sm font-medium text-blue-900">Stock value</p>
                    <p class="text-xs text-blue-700/70">Current total</p>
                </div>
            </div>
        </div>

        @if ($products->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-sm">
                <p class="text-lg font-semibold text-slate-900">Your inventory is ready for its first item.</p>
                <p class="mt-2 text-sm text-slate-500">Add a product to start tracking campus supplies.</p>
                <div class="mt-6">
                    <x-button href="{{ route('products.create') }}">Create first product</x-button>
                </div>
            </div>
        @else
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-[0_20px_60px_-35px_rgba(15,23,42,0.3)]">
                <div class="flex flex-col gap-1 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-semibold text-slate-950">All products</h2>
                        <p class="mt-1 text-sm text-slate-500">Manage your catalog and stock levels.</p>
                    </div>
                    <span class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">{{ $products->count() }} records</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Name</th>
                            <th class="px-6 py-4">SKU</th>
                            <th class="px-6 py-4">Qty</th>
                            <th class="px-6 py-4">Price</th>
                            <th class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($products as $product)
                            <x-product-row :product="$product" />
                        @endforeach
                    </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>
</x-layout>
