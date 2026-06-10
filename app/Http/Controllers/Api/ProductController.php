<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Product\StoreProductRequest;
use App\Http\Requests\Api\Product\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $products = Product::with('seller')->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully.',
            'data' => $products,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $product = Product::with('seller')->find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.',
                'data' => [],
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product retrieved successfully.',
            'data' => $product,
        ]);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($user?->role !== 'seller') {
            return response()->json([
                'success' => false,
                'message' => 'Only seller can create products.',
                'data' => [],
            ], 403);
        }

        $product = Product::create([
            'user_id' => $user->id,
            'name' => $request->validated('name'),
            'price' => $request->validated('price'),
            'description' => $request->validated('description'),
            'stock' => $request->validated('stock'),
        ]);

        $product->load('seller');

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully.',
            'data' => $product,
        ], 201);
    }

    public function update(UpdateProductRequest $request, int $id): JsonResponse
    {
        $user = $request->user();

        if ($user?->role !== 'seller') {
            return response()->json([
                'success' => false,
                'message' => 'Only seller can update products.',
                'data' => [],
            ], 403);
        }

        $product = Product::find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.',
                'data' => [],
            ], 404);
        }

        if ((int) $product->user_id !== (int) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not allowed to update this product.',
                'data' => [],
            ], 403);
        }

        $product->update($request->validated());
        $product->load('seller');

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully.',
            'data' => $product,
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        if ($user?->role !== 'seller') {
            return response()->json([
                'success' => false,
                'message' => 'Only seller can delete products.',
                'data' => [],
            ], 403);
        }

        $product = Product::find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.',
                'data' => [],
            ], 404);
        }

        if ((int) $product->user_id !== (int) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not allowed to delete this product.',
                'data' => [],
            ], 403);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully.',
            'data' => [],
        ]);
    }
}
