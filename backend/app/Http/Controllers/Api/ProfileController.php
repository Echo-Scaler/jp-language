<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Models\UserProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user()->load('profile');

        return response()->json([
            'success' => true,
            'data' => new UserResource($user),
            'meta' => [
                'timestamp' => now()->toIso8601String(),
            ],
            'error' => null,
        ], 200);
    }

    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        DB::transaction(function () use ($user, $validated) {
            if (isset($validated['name'])) {
                $user->update(['name' => $validated['name']]);
            }

            $profileData = array_intersect_key($validated, array_flip([
                'jlpt_target_level',
                'daily_goal_minutes',
            ]));

            if (! empty($profileData)) {
                UserProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    $profileData
                );
            }
        });

        return response()->json([
            'success' => true,
            'data' => new UserResource($user->fresh('profile')),
            'meta' => [
                'timestamp' => now()->toIso8601String(),
            ],
            'error' => null,
        ], 200);
    }
}
