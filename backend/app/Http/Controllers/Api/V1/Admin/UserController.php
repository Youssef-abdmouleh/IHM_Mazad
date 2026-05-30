<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = User::query();

        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nom', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json(UserResource::collection($users));
    }

    public function show(User $user): JsonResponse
    {
        $user->load(['encheres', 'offres', 'litiges']);

        return response()->json(new UserResource($user));
    }

    public function block(User $user): JsonResponse
    {
        $user->update(['estActif' => false]);
        $user->tokens()->delete();

        Notification::create([
            'message' => 'Votre compte a été désactivé par un administrateur.',
            'dateEnvoi' => now(),
            'type' => 'account_blocked',
            'user_id' => $user->id,
        ]);

        return response()->json([
            'message' => 'Utilisateur bloqué.',
            'user' => new UserResource($user),
        ]);
    }

    public function destroy(User $user): JsonResponse
    {
        $user->tokens()->delete();
        $user->delete();

        return response()->json(['message' => 'Utilisateur supprimé.']);
    }
}
