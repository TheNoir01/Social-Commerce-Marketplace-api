<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceTransaction;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminMonitoringController extends Controller
{
    public function products(Request $request): JsonResponse
    {
        if ($request->user()?->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Only admin can access product monitoring.',
                'data' => [],
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully.',
            'data' => Product::with('seller')->latest()->paginate(10),
        ]);
    }

    public function transactions(Request $request): JsonResponse
    {
        if ($request->user()?->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Only admin can access transaction monitoring.',
                'data' => [],
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Transactions retrieved successfully.',
            'data' => MarketplaceTransaction::with(['order.user', 'voucher'])->latest()->paginate(10),
        ]);
    }
}
