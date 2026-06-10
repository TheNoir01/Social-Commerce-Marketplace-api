<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Cart\StoreCartItemRequest;
use App\Http\Requests\Api\Cart\UpdateCartItemRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $cart = $this->cartService->resolve($request->user());

        return response()->json([
            'success' => true,
            'message' => 'Cart retrieved successfully. ',
            'data' => $this->cartService->format($cart),
        ]);
    }

    public function store(StoreCartItemRequest $request): JsonResponse
    {
        $product = Product::find($request->validated('product_id'));

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.',
                'data' => [],
            ], 404);
        }

        try {
            $cart = $this->cartService->addItem($request->user(), $product, (int) $request->validated('quantity'));
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => [],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Cart item saved successfully.',
            'data' => $this->cartService->format($cart),
        ]);
    }

    public function update(UpdateCartItemRequest $request, int $id): JsonResponse
    {
        $cart = $this->cartService->resolve($request->user());
        $cartItem = CartItem::with('product', 'cart')->where('cart_id', $cart->id)->where('id', $id)->first();

        if (! $cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found.',
                'data' => [],
            ], 404);
        }

        try {
            $cart = $this->cartService->updateItem($request->user(), $cartItem, (int) $request->validated('quantity'));
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => [],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Cart item updated successfully.',
            'data' => $this->cartService->format($cart),
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $cart = $this->cartService->resolve($request->user());
        $cartItem = CartItem::with('product', 'cart')->where('cart_id', $cart->id)->where('id', $id)->first();

        if (! $cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found.',
                'data' => [],
            ], 404);
        }

        try {
            $cart = $this->cartService->removeItem($request->user(), $cartItem);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => [],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Cart item deleted successfully.',
            'data' => $this->cartService->format($cart),
        ]);
    }
}
