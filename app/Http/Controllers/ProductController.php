<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();

        $lowStockCount = 0;
        foreach ($products as $product) {
            if ($product->isLowStock()) {
                $lowStockCount++;
            }
        }

        $totalStockValue = 0;
        foreach ($products as $product) {
            $totalStockValue += $product->stockValue();
        }

        return view('products.index', compact('products', 'lowStockCount', 'totalStockValue'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        Product::create($request->validate($this->rules()));

        return redirect()->route('products.index')->with('success', 'Product added.');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit')->with('product', $product);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($request->validate($this->rules($product)));

        return redirect()->route('products.show', $product)->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }

    /**
     * @return array<string, array<int, string|Unique>>
     */
    private function rules(?Product $product = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'sku' => [
                'required',
                'string',
                'max:20',
                Rule::unique('products', 'sku')->ignore($product),
            ],
            'quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
        ];
    }
}
