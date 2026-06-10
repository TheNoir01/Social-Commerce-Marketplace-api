<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Checkout\StoreCheckoutRequest;
use App\Models\Cart;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
    }

    public function store(StoreCheckoutRequest $request): JsonResponse
    {
        $user = $request->user();
        $cart = Cart::where('user_id', $user->id)->first();

        if (! $cart) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty.',
                'data' => [],
            ], 400);
        }

        try {
            $result = $this->orderService->checkout(
                $user,
                $cart,
                $request->validated('voucher_code'),
                $request->validated('payment_method')
            );

            return response()->json([
                'success' => true,
                'message' => 'Checkout successful.',
                'data' => [
                    'order_id' => $result['order']->id,
                    'subtotal_amount' => (float) $result['gross_total'],
                    'discount_amount' => (float) $result['discount_amount'],
                    'total_price' => (float) $result['net_total'],
                    'voucher' => $result['order']->voucher?->only(['id', 'code', 'name', 'type', 'value']),
                    'transaction' => $result['order']->transaction?->only(['id', 'status', 'payment_method', 'amount', 'discount_amount', 'net_amount']),
                    'status' => $result['order']->status,
                ],
            ], 201);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Checkout failed', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Checkout failed. Please try again later.',
                'data' => [],
            ], 500);
        }
    }
}
