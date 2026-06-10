<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Review\StoreReviewRequest;
use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request): JsonResponse
    {
        $user = $request->user();
        $productId = (int) $request->validated('product_id');

        $hasCompletedOrder = OrderItem::query()
            ->where('product_id', $productId)
            ->whereHas('order', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('status', 'completed');
            })
            ->exists();

        if (! $hasCompletedOrder) {
            return response()->json([
                'success' => false,
                'message' => 'You can only review products from completed orders.',
                'data' => [],
            ], 403);
        }

        $review = Review::updateOrCreate(
            [
                'user_id' => $user->id,
                'product_id' => $productId,
            ],
            [
                'rating' => $request->validated('rating'),
                'comment' => $request->validated('comment'),
            ]
        );

        $review->load('user', 'product');

        return response()->json([
            'success' => true,
            'message' => 'Review saved successfully.',
            'data' => $review,
        ], 201);
    }

    public function productReviews(int $id): JsonResponse
    {
        $reviews = Review::with('user')
            ->where('product_id', $id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Product reviews retrieved successfully.',
            'data' => [
                'average_rating' => round((float) Review::where('product_id', $id)->avg('rating'), 2),
                'reviews' => $reviews,
            ],
        ]);
    }
}
