@props(['product'])

<form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Delete this product?')">
    @csrf
    @method('DELETE')

    <x-button variant="danger">Delete</x-button>
</form>