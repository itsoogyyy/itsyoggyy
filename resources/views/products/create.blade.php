<x-layout title="Add Product">
    <x-alert type="success" />

    <section class="mx-auto max-w-4xl">
        <div class="mb-8 max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">New inventory item</p>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">Add Product</h1>
            <p class="mt-2 text-sm leading-6 text-slate-600">Create a new product record with the details your team needs.</p>
        </div>

        <form action="{{ route('products.store') }}" method="POST" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-[0_20px_60px_-30px_rgba(15,23,42,0.25)] sm:p-8">
            @csrf

            <x-product-fields />

            <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                <x-button>Save Product</x-button>
                <x-button variant="secondary" href="{{ route('products.index') }}">Cancel</x-button>
            </div>
        </form>
    </section>
</x-layout>
