<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(): View
    {
        return view('product');
    }

    public function GetByID(string|int $productID): View
    {
        return view('product', ['productID' => $productID]);
    }

    // 1. Create function create() -> view createproduct
    public function create(): View
    {
        try {
            $categories = Category::all();
        } catch (\Throwable $e) {
            $categories = collect();
        }

        return view('products.createproduct', compact('categories'));
    }

    // 2. Create function store() -> make product
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'productname' => 'required|string|max:255|unique:products,productname',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'required|exists:categories,categoryid',
        ]);

        Product::create($validatedData);

        return redirect('/product/list')
            ->with('success', 'Product created successfully!');
    }

    // 3. Create function index() -> view listproduct
    public function index(): View
    {
        $product = Product::with('category')->get();

        return view('products.listproduct', compact('product'));
    }

    // 4. Edit product form
    public function edit(int $id): View
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('products.editproduct', compact('product', 'categories'));
    }

    // 5. Update product
    public function update(Request $request, int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $validatedData = $request->validate([
            'productname' => 'required|string|max:255|unique:products,productname,'.$product->productid.',productid',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'required|exists:categories,categoryid',
        ]);

        $product->update($validatedData);

        return redirect()->route('product.list')
            ->with('success', 'Product updated successfully!');
    }

    // 6. Confirm delete product page
    public function delete(int $productid): View
    {
        $product = Product::findOrFail($productid);

        return view('products.deleteproduct', compact('product'));
    }

    // 7. Create function destroy() -> Request Delete Data
    public function destroy(int $productid): RedirectResponse
    {
        $product = Product::findOrFail($productid);
        $product->delete();

        return redirect()->route('product.list')
            ->with('success', 'Product deleted successfully!');
    }
}
