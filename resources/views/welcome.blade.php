<x-layout title="Campus Supply Inventory">
    <section class="mx-auto grid max-w-5xl gap-6 lg:grid-cols-[1.25fr_0.75fr]">
        <div class="rounded-3xl bg-slate-950 p-8 text-white shadow-2xl shadow-slate-300/40 sm:p-12">
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-blue-300">Inventory, simplified</p>
            <h1 class="mt-6 max-w-xl text-4xl font-semibold tracking-tight sm:text-6xl">
                A calmer way to manage campus supplies.
            </h1>
            <p class="mt-6 max-w-lg text-base leading-7 text-slate-300">
                Keep every product, price, and stock level in one focused workspace designed for clarity.
            </p>
            <div class="mt-10 flex flex-wrap gap-3">
                <x-button href="{{ route('products.index') }}">View products</x-button>
                <x-button variant="secondary" href="{{ route('products.create') }}">Add a product</x-button>
            </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-1">
            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                <p class="text-4xl font-semibold tracking-tight text-slate-950">01</p>
                <p class="mt-8 text-sm font-semibold text-slate-900">Know what you have</p>
                <p class="mt-2 text-sm leading-6 text-slate-500">See quantities and low-stock signals at a glance.</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-blue-50 p-7 shadow-sm">
                <p class="text-4xl font-semibold tracking-tight text-blue-700">02</p>
                <p class="mt-8 text-sm font-semibold text-slate-900">Move with confidence</p>
                <p class="mt-2 text-sm leading-6 text-slate-600">Update product details quickly as your inventory changes.</p>
            </div>
        </div>
    </section>
</x-layout>
