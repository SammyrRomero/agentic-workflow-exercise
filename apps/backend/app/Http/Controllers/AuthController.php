<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->login(
                $request->input('username'),
                $request->input('password'),
            );

            return response()->json([
                'success' => true,
                'data' => $result,
                'error' => null,
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'data' => null,
                'error' => $e->getMessage(),
            ], 401);
        }
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->register($request->validated());

            return response()->json([
                'success' => true,
                'data' => $result,
                'error' => null,
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'data' => null,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());

        return response()->json([
            'success' => true,
            'data' => [
                'message' => 'Logged out successfully.',
            ],
            'error' => null,
        ]);
    }

    public function user(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'error' => null,
        ]);
    }

    public function tokens(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->authService->tokens($request->user()),
            'error' => null,
        ]);
    }

    public function revokeToken(Request $request, int $id): JsonResponse
    {
        $this->authService->revokeToken($request->user(), $id);

        return response()->json([
            'success' => true,
            'data' => ['message' => 'Token revoked successfully.'],
            'error' => null,
        ]);
    }

    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        try {
            $this->authService->changePassword(
                $request->user(),
                $request->input('current_password'),
                $request->input('new_password'),
            );

            return response()->json([
                'success' => true,
                'data' => ['message' => 'Password updated successfully.'],
                'error' => null,
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'data' => null,
                'error' => $e->getMessage(),
            ], 422);
        }
    }
}
