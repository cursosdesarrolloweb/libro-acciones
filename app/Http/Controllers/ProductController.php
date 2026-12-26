<?php

namespace App\Http\Controllers;

use App\Actions\Products\CreateProductAction;
use App\Actions\Products\UpdateProductAction;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('products.index', [
            'products' => Product::where('is_available', true)->get(),
        ]);
    }

    public function create(): View
    {
        return view('products.form', [
            'product' => new Product,
            'categories' => Category::all(),
        ]);
    }

    public function edit(Product $product): View
    {
        return view('products.form', [
            'product' => $product,
            'categories' => Category::all(),
        ]);
    }

    public function store(
        ProductRequest $request, CreateProductAction $createProduct,
    ): RedirectResponse {
        $createProduct($request->validated(), $request->file('image'));

        return redirect()->route('products.index')
            ->with('status', 'Hemos creado el producto.');
    }

    public function update(
        ProductRequest $request,
        Product $product,
        UpdateProductAction $updateProduct,
    ): RedirectResponse {
        $updateProduct(
            $product, $request->validated(), $request->file('image'),
        );

        return redirect()->route('products.index')
            ->with('status', 'Hemos guardado los cambios.');
    }
}
