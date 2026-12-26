<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Mail\ProductCreatedMail;
use App\Models\Category;
use App\Models\Product;
use App\Services\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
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
        ProductRequest $request, ImageStorage $images,
    ): RedirectResponse {
        $product = Product::create($request->safe(['name', 'price']));

        $product->categories()->sync($request->validated('categories', []));

        if ($request->hasFile('image')) {
            $product->update([
                'image' => $images->store($request->file('image'), 'products'),
            ]);
        }

        Mail::to('almacen@example.com')->send(new ProductCreatedMail($product));

        return redirect()->route('products.index')
            ->with('status', 'Hemos creado el producto.');
    }

    public function update(
        ProductRequest $request, Product $product, ImageStorage $images,
    ): RedirectResponse {
        $product->update($request->safe(['name', 'price']));

        $product->categories()->sync($request->validated('categories', []));

        if ($request->hasFile('image')) {
            $images->delete($product->image);

            $product->update([
                'image' => $images->store($request->file('image'), 'products'),
            ]);
        }

        return redirect()->route('products.index')
            ->with('status', 'Hemos guardado los cambios.');
    }
}
