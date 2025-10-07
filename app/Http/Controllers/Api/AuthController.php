<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\SignupRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends BaseController
{
    private AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function signup(SignupRequest $request): JsonResponse
    {
        try {

            $result = $this->authService->signup($request->validated());

            return $this->successResponse($result, 'User registered successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Registration failed: ' . $e->getMessage(), 500);
        }
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->login($request->validated());

            if (!$result) {
                return $this->errorResponse('Invalid credentials', 401);
            }

            return $this->successResponse($result, 'Login successful');
        } catch (\Exception $e) {
            return $this->errorResponse('Login failed: ' . $e->getMessage(), 500);
        }
    }

    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->forgotPassword($request->phone);

            if (!$result) {
                return $this->errorResponse('Phone number not found', 404);
            }

            return $this->successResponse(null, 'OTP sent successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to send OTP: ' . $e->getMessage(), 500);
        }
    }

    public function verifyOtp(VerifyOtpRequest $request): JsonResponse
    {
        try {
            $user = $this->authService->verifyOtp($request->validated());

            if (!$user) {
                return $this->errorResponse('Invalid or expired OTP', 400);
            }

            return $this->successResponse(['user' => $user], 'OTP verified successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('OTP verification failed: ' . $e->getMessage(), 500);
        }
    }

    public function user(): JsonResponse
    {
        try {
            $user = $this->authService->getCurrentUser();

            return $this->successResponse(['user' => $user], 'User retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get user: ' . $e->getMessage(), 500);
        }
    }

    public function logout(): JsonResponse
    {
        try {
            $result = $this->authService->logout();

            if (!$result) {
                return $this->errorResponse('Logout failed', 400);
            }

            return $this->successResponse(null, 'Logged out successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Logout failed: ' . $e->getMessage(), 500);
        }
    }
}