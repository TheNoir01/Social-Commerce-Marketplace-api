<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\MarketplaceTransaction;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private readonly VoucherService $voucherService
    ) {
    }

    public function checkout(User $user, Cart $cart, ?string $voucherCode = null, ?string $paymentMethod = null): array
    {
        return DB::transaction(function () use ($user, $cart, $voucherCode, $paymentMethod) {
            $cart->load('items.product.seller');

            if ($cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $cartItemIds = $cart->items->pluck('id')->all();
            $lockedCartItems = $cart->items()->whereIn('id', $cartItemIds)->with('product')->get();
            $grossTotal = 0.0;

            foreach ($lockedCartItems as $item) {
                $product = Product::query()->whereKey($item->product_id)->lockForUpdate()->firstOrFail();

                if ($item->quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'stock' => "Stok produk {$product->name} tidak mencukupi.",
                    ]);
                }

                $grossTotal += (float) bcmul((string) $product->price, (string) $item->quantity, 2);

                $product->decrement('stock', $item->quantity);
            }

            [$voucher, $discountAmount] = $this->voucherService->resolve($voucherCode, $grossTotal);
            $netTotal = round(max($grossTotal - $discountAmount, 0), 2);

            if ($voucher) {
                $voucher->increment('used_count');
            }

            $order = Order::create([
                'user_id' => $user->id,
                'voucher_id' => $voucher?->id,
                'subtotal_amount' => $grossTotal,
                'discount_amount' => $discountAmount,
                'total_price' => $netTotal,
                'status' => 'pending',
            ]);

            foreach ($lockedCartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);
            }

            MarketplaceTransaction::create([
                'order_id' => $order->id,
                'voucher_id' => $voucher?->id,
                'amount' => $grossTotal,
                'discount_amount' => $discountAmount,
                'net_amount' => $netTotal,
                'payment_method' => $paymentMethod ?? 'manual',
                'status' => 'pending',
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'pending',
                'note' => 'Order created from checkout.',
                'changed_by' => $user->id,
            ]);

            $cart->items()->delete();

            return [
                'order' => $order->load(['items.product.seller', 'voucher', 'transaction', 'statusHistories']),
                'gross_total' => $grossTotal,
                'discount_amount' => $discountAmount,
                'net_total' => $netTotal,
            ];
        });
    }

    public function updateStatus(Order $order, string $newStatus, User $actor): Order
    {
        $allowedProgression = [
            'pending' => ['processed'],
            'processed' => ['shipped'],
            'shipped' => ['completed'],
            'completed' => [],
        ];

        if (! in_array($newStatus, $allowedProgression[$order->status] ?? [], true)) {
            throw ValidationException::withMessages([
                'status' => 'Invalid status transition.',
            ]);
        }

        return DB::transaction(function () use ($order, $newStatus, $actor) {
            $order->update(['status' => $newStatus]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $newStatus,
                'note' => 'Status updated by seller.',
                'changed_by' => $actor->id,
            ]);

            $order->load('transaction');

            if ($newStatus === 'completed' && $order->transaction) {
                $order->transaction->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
            }

            return $order->fresh(['items.product.seller', 'voucher', 'transaction', 'statusHistories']);
        });
    }

    public function tracking(Order $order): array
    {
        return [
            'order_id' => $order->id,
            'current_status' => $order->status,
            'timeline' => $order->statusHistories()
                ->with('changer:id,name,role')
                ->orderBy('created_at')
                ->get(),
        ];
    }

    public function buyerOrders(User $user)
    {
        return Order::with(['items.product.seller', 'voucher', 'transaction', 'statusHistories'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);
    }

    public function sellerOrders(User $user)
    {
        return Order::with(['items.product.seller', 'voucher', 'transaction', 'statusHistories'])
            ->whereHas('items.product', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->distinct()
            ->latest()
            ->paginate(10);
    }

    public function transactionHistory(User $user)
    {
        return MarketplaceTransaction::with(['order.user', 'order.items.product.seller', 'voucher'])
            ->whereHas('order', function ($query) use ($user) {
                if ($user->role === 'buyer') {
                    $query->where('user_id', $user->id);
                    return;
                }

                if ($user->role === 'seller') {
                    $query->whereHas('items.product', function ($productQuery) use ($user) {
                        $productQuery->where('user_id', $user->id);
                    });
                    return;
                }
            })
            ->latest()
            ->paginate(10);
    }
}
