<x-layout title="Edit Product">
    <x-alert type="success" />

    <section class="mx-auto max-w-4xl">
        <div class="mb-8 max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">Inventory maintenance</p>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">Edit Product</h1>
            <p class="mt-2 text-sm leading-6 text-slate-600">Keep this product's information accurate and ready to act on.</p>
        </div>

        <form action="{{ route('products.update', $product) }}" method="POST" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-[0_20px_60px_-30px_rgba(15,23,42,0.25)] sm:p-8">
            @csrf
            @method('PUT')

            <x-product-fields :product="$product" />

            <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                <x-button>Update Product</x-button>
                <x-button variant="secondary" :href="route('products.show', $product)">Cancel</x-button>
            </div>
        </form>
    </section>
</x-layout>
