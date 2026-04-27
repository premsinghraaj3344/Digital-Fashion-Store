<?php

namespace App\Core\Modules\Auth\Services;

use App\Core\Modules\Auth\DTOs\LoginDTO;
use App\Core\Modules\Auth\DTOs\RegisterDTO;
use App\Core\Modules\Auth\Repositories\UserRepository;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(private UserRepository $userRepository) {}

    public function register(RegisterDTO $dto): array
    {
        $user = $this->userRepository->create([
            'name'     => $dto->name,
            'email'    => $dto->email,
            'password' => Hash::make($dto->password),
            'phone'    => $dto->phone,
            'role'     => $dto->role,
            'is_active' => true,
        ]);

        // Create wallet for every user
        Wallet::create([
            'user_id'  => $user->id,
            'balance'  => 0,
            'currency' => 'NPR',
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }

    public function login(LoginDTO $dto): array
    {
        $user = $this->userRepository->findByEmail($dto->email);

        if (!$user || !Hash::check($dto->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your account has been deactivated.'],
            ]);
        }

        $this->userRepository->updateLastLogin($user->id);

        // Revoke old tokens if not remember
        if (!$dto->remember) {
            $user->tokens()->delete();
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user'  => $user->fresh(),
            'token' => $token,
        ];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    public function refreshToken(User $user): array
    {
        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return ['token' => $token];
    }

    public function updateProfile(User $user, array $data): User
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);
        return $user->fresh();
    }
}
