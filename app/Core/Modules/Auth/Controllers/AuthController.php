<?php

namespace App\Core\Modules\Auth\Controllers;

use App\Core\Base\BaseController;
use App\Core\Modules\Auth\DTOs\LoginDTO;
use App\Core\Modules\Auth\DTOs\RegisterDTO;
use App\Core\Modules\Auth\Requests\LoginRequest;
use App\Core\Modules\Auth\Requests\RegisterRequest;
use App\Core\Modules\Auth\Requests\UpdateProfileRequest;
use App\Core\Modules\Auth\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends BaseController
{
    public function __construct(private AuthService $authService) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $dto    = RegisterDTO::fromArray($request->validated());
        $result = $this->authService->register($dto);

        return $this->created([
            'user'  => $result['user'],
            'token' => $result['token'],
        ], 'Registration successful');
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $dto    = LoginDTO::fromArray($request->validated());
        $result = $this->authService->login($dto);

        return $this->success([
            'user'  => $result['user'],
            'token' => $result['token'],
        ], 'Login successful');
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());
        return $this->success(null, 'Logged out successfully');
    }

    public function me(Request $request): JsonResponse
    {
        return $this->success($request->user()->load('shop', 'wallet'));
    }

    public function refresh(Request $request): JsonResponse
    {
        $result = $this->authService->refreshToken($request->user());
        return $this->success($result, 'Token refreshed');
    }

    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $this->authService->updateProfile($request->user(), $request->validated());
        return $this->success($user, 'Profile updated');
    }
}
