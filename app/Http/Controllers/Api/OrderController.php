<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Order\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->role !== 'buyer') {
            return response()->json([
                'success' => false,
                'message' => 'Only buyer can view orders.',
                'data' => [],
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Orders retrieved successfully.',
            'data' => $this->orderService->buyerOrders($user),
        ]);
    }

    public function sellerIndex(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->role !== 'seller') {
            return response()->json([
                'success' => false,
                'message' => 'Only seller can view seller orders.',
                'data' => [],
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Seller orders retrieved successfully.',
            'data' => $this->orderService->sellerOrders($user),
        ]);
    }

    public function tracking(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $order = Order::with('statusHistories.changer', 'items.product.seller', 'transaction', 'voucher')->find($id);

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
                'data' => [],
            ], 404);
        }

        $allowed = $user->role === 'buyer'
            ? (int) $order->user_id === (int) $user->id
            : ($user->role === 'seller' && $order->items->contains(fn ($item) => (int) $item->product->user_id === (int) $user->id));

        if (! $allowed) {
            return response()->json([
                'success' => false,
                'message' => 'You are not allowed to access this order.',
                'data' => [],
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order tracking retrieved successfully.',
            'data' => $this->orderService->tracking($order),
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, int $id): JsonResponse
    {
        $user = $request->user();

        if ($user->role !== 'seller') {
            return response()->json([
                'success' => false,
                'message' => 'Only seller can update order status.',
                'data' => [],
            ], 403);
        }

        $order = Order::with('items.product')->find($id);

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
                'data' => [],
            ], 404);
        }

        $sellerOwnsOrder = $order->items->contains(fn ($item) => (int) $item->product->user_id === (int) $user->id);

        if (! $sellerOwnsOrder) {
            return response()->json([
                'success' => false,
                'message' => 'You are not allowed to update this order.',
                'data' => [],
            ], 403);
        }

        try {
            $updatedOrder = $this->orderService->updateStatus($order, $request->validated('status'), $user);

            return response()->json([
                'success' => true,
                'message' => 'Order status updated successfully.',
                'data' => [
                    'order_id' => $updatedOrder->id,
                    'status' => $updatedOrder->status,
                    'updated_at' => $updatedOrder->updated_at,
                ],
            ]);
        } catch (ValidationException $e) {
            throw $e;
        }
    }
}
