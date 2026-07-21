<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(
        private readonly UserRepository $userRepository,
    ) {}

    /** @return array{token: string, user: array{id: int, name: string, email: string, role: string}} */
    public function login(string $username, string $password): array
    {
        $user = $this->userRepository->findByUsername($username);

        if (! $user || ! Hash::check($password, $user->password)) {
            throw new \InvalidArgumentException('The provided credentials are incorrect.');
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ];
    }

    /** @param array<string, mixed> $data @return array{token: string, user: array{id: int, username: string, name: string, email: string, role: string}} */
    public function register(array $data): array
    {
        $data['password'] = Hash::make($data['password']);
        $data['role'] = $data['role'] ?? 'admin';
        $user = $this->userRepository->create($data);

        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    /** @return array<int, array{id: int, name: string, last_used_at: ?string}> */
    public function tokens(User $user): array
    {
        return $user->tokens()->get()->map(fn ($t) => [
            'id' => $t->id,
            'name' => $t->name,
            'last_used_at' => $t->last_used_at?->toIso8601String(),
        ])->toArray();
    }

    public function revokeToken(User $user, int $tokenId): void
    {
        $token = $user->tokens()->where('id', $tokenId)->first();
        if ($token) {
            $token->delete();
        }
    }

    public function changePassword(User $user, string $currentPassword, string $newPassword): void
    {
        if (! Hash::check($currentPassword, $user->password)) {
            throw new \InvalidArgumentException('Current password is incorrect.');
        }

        $user->update([
            'password' => Hash::make($newPassword),
            'last_password_change' => now(),
        ]);
    }
}
