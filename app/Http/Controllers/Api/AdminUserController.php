<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $authUser = $request->user();

        if ($authUser?->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Only admin can access users data.',
                'data' => [],
            ], 403);
        }

        $users = User::select('id', 'name', 'email', 'role', 'created_at')
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'message' => 'Users retrieved successfully.',
            'data' => $users,
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $authUser = $request->user();

        if ($authUser?->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Only admin can delete users.',
                'data' => [],
            ], 403);
        }

        $user = User::find($id);

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
                'data' => [],
            ], 404);
        }

        if ((int) $user->id === (int) $authUser->id) {
            return response()->json([
                'success' => false,
                'message' => 'Admin cannot delete own account.',
                'data' => [],
            ], 422);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully.',
            'data' => [],
        ]);
    }
}
