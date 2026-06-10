<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceTransaction;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user?->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Only admin can access dashboard data.',
                'data' => [],
            ], 403);
        }

        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalTransactions = MarketplaceTransaction::count();
        $revenue = (float) MarketplaceTransaction::where('status', 'paid')->sum('net_amount');

        $ordersByStatus = [
            'pending' => Order::where('status', 'pending')->count(),
            'processed' => Order::where('status', 'processed')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'completed' => Order::where('status', 'completed')->count(),
        ];

        $transactionsByStatus = [
            'pending' => MarketplaceTransaction::where('status', 'pending')->count(),
            'paid' => MarketplaceTransaction::where('status', 'paid')->count(),
            'failed' => MarketplaceTransaction::where('status', 'failed')->count(),
        ];

        $recentOrders = Order::with('user')
            ->latest()
            ->limit(8)
            ->get()
            ->map(function (Order $order) {
                return [
                    'id' => $order->id,
                    'type' => 'order',
                    'title' => 'Order #' . $order->id,
                    'description' => 'Order by ' . ($order->user?->name ?? 'Unknown user'),
                    'status' => $order->status,
                    'created_at' => $order->created_at,
                ];
            });

        $recentUsers = User::latest()
            ->limit(5)
            ->get()
            ->map(function (User $recentUser) {
                return [
                    'id' => $recentUser->id,
                    'type' => 'user',
                    'title' => 'New user: ' . $recentUser->name,
                    'description' => 'Role: ' . $recentUser->role,
                    'status' => null,
                    'created_at' => $recentUser->created_at,
                ];
            });

        $recentTransactions = MarketplaceTransaction::with('order.user')
            ->latest()
            ->limit(5)
            ->get()
            ->map(function (MarketplaceTransaction $transaction) {
                return [
                    'id' => $transaction->id,
                    'type' => 'transaction',
                    'title' => 'Transaction #' . $transaction->id,
                    'description' => 'Order #' . $transaction->order_id,
                    'status' => $transaction->status,
                    'created_at' => $transaction->created_at,
                ];
            });

        $activities = $recentOrders
            ->concat($recentUsers)
            ->concat($recentTransactions)
            ->sortByDesc('created_at')
            ->take(10)
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Admin dashboard data retrieved successfully.',
            'data' => [
                'totals' => [
                    'users' => $totalUsers,
                    'products' => $totalProducts,
                    'orders' => $totalOrders,
                    'transactions' => $totalTransactions,
                    'revenue' => $revenue,
                ],
                'order_status_chart' => $ordersByStatus,
                'transaction_status_chart' => $transactionsByStatus,
                'latest_activities' => $activities,
            ],
        ]);
    }
}
