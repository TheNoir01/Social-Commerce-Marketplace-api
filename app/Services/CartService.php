<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;

class CartService
{
    public function resolve(User $user): Cart
    {
        return Cart::with(['items.product.seller'])->firstOrCreate([
            'user_id' => $user->id,
        ]);
    }

    public function addItem(User $user, Product $product, int $quantity): Cart
    {
        $cart = $this->resolve($user);

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = $cartItem ? $cartItem->quantity + $quantity : $quantity;

        if ($newQuantity > $product->stock) {
            throw new \RuntimeException('Quantity exceeds available stock.');
        }

        if ($cartItem) {
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return $this->resolve($user);
    }

    public function updateItem(User $user, CartItem $cartItem, int $quantity): Cart
    {
        $this->ensureOwnership($user, $cartItem);

        if ($quantity > $cartItem->product->stock) {
            throw new \RuntimeException('Quantity exceeds available stock.');
        }

        $cartItem->update(['quantity' => $quantity]);

        return $this->resolve($user);
    }

    public function removeItem(User $user, CartItem $cartItem): Cart
    {
        $this->ensureOwnership($user, $cartItem);
        $cartItem->delete();

        return $this->resolve($user);
    }

    public function format(Cart $cart): array
    {
        $items = $cart->items->map(function (CartItem $item) {
            $subtotal = (float) bcmul((string) $item->product->price, (string) $item->quantity, 2);

            return [
                'id' => $item->id,
                'quantity' => $item->quantity,
                'subtotal' => $subtotal,
                'product' => [
                    'id' => $item->product->id,
                    'name' => $item->product->name,
                    'price' => (float) $item->product->price,
                    'stock' => $item->product->stock,
                    'seller' => [
                        'id' => $item->product->seller?->id,
                        'name' => $item->product->seller?->name,
                    ],
                ],
            ];
        })->values();

        return [
            'id' => $cart->id,
            'user_id' => $cart->user_id,
            'items_count' => $items->count(),
            'total_amount' => (float) $items->sum('subtotal'),
            'items' => $items,
        ];
    }

    private function ensureOwnership(User $user, CartItem $cartItem): void
    {
        if ((int) $cartItem->cart->user_id !== (int) $user->id) {
            throw new \RuntimeException('You are not allowed to access this cart item.');
        }
    }
}
