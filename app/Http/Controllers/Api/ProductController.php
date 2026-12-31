<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::with('category')->get();

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $productname = $request->query('productname');

        $products = Product::with('category')
            ->when(is_string($productname) && $productname !== '', function ($query) use ($productname): void {
                $query->where('productname', 'like', '%'.$productname.'%');
            })
            ->get();

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'productname' => 'required|string|max:255|unique:products,productname',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'required|exists:categories,categoryid',
        ]);

        $product = Product::create($validated);
        $product->load('category');

        return response()->json([
            'success' => true,
            'data' => $product,
        ], 201);
    }

    public function show(Product $product): JsonResponse
    {
        $product->load('category');

        return response()->json([
            'success' => true,
            'data' => $product,
        ]);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'productname' => 'required|string|max:255|unique:products,productname,'.$product->productid.',productid',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'required|exists:categories,categoryid',
        ]);

        $product->update($validated);
        $product->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Product update successfully',
            'data' => $product,
        ]);
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->load('category');
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product delete successfully',
            'data' => $product,
        ]);
    }
}
