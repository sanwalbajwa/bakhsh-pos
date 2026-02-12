<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    // Get all products
    public function index(): JsonResponse
    {
        $products = Product::orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data'    => $products,
        ]);
    }

    // Get single product
    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $product,
        ]);
    }

    // Create new product
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'generic_name'  => 'nullable|string|max:255',
            'sku'           => 'required|string|unique:products,sku',
            'barcode'       => 'nullable|string|unique:products,barcode',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'cost_price'    => 'nullable|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'reorder_level' => 'required|integer|min:0',
            'unit'          => 'required|string',
            'manufacturer'  => 'nullable|string|max:255',
            'category'      => 'nullable|string|max:255',
            'expiry_date'   => 'nullable|date',
            'is_active'     => 'boolean',
        ]);

        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data'    => $product,
        ], 201);
    }

    // Update product
    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'generic_name'  => 'nullable|string|max:255',
            'sku'           => 'required|string|unique:products,sku,' . $product->id,
            'barcode'       => 'nullable|string|unique:products,barcode,' . $product->id,
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'cost_price'    => 'nullable|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'reorder_level' => 'required|integer|min:0',
            'unit'          => 'required|string',
            'manufacturer'  => 'nullable|string|max:255',
            'category'      => 'nullable|string|max:255',
            'expiry_date'   => 'nullable|date',
            'is_active'     => 'boolean',
        ]);

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data'    => $product,
        ]);
    }

    // Delete product
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully',
        ]);
    }

    // Search products
    public function search(Request $request): JsonResponse
    {
        $query = Product::query();

        // Search by name, generic name, or SKU
        if ($request->has('q')) {
            $search = $request->input('q');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('generic_name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->has('category')) {
            $query->where('category', $request->input('category'));
        }

        // Filter by low stock
        if ($request->boolean('low_stock')) {
            $query->whereRaw('stock <= reorder_level');
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $products = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data'    => $products,
        ]);
    }
}
