<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Carbon\Carbon;

class AuthService
{
    private UserRepository $userRepository;
    private NotificationService $notificationService;

    public function __construct(
        UserRepository $userRepository,
        NotificationService $notificationService
    ) {
        $this->userRepository = $userRepository;
        $this->notificationService = $notificationService;
    }

    public function signup(array $data): array
    {
        $data['password'] = Hash::make($data['password']);
        
        $user = $this->userRepository->create($data);
        $token = JWTAuth::fromUser($user);

        // Send welcome notification
        if (isset($data['fcm_token']) && $data['fcm_token']) {
            $this->notificationService->sendWelcomeNotification($data['fcm_token'], $user->name);
        }

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    public function login(array $data): ?array
    {
        $user = $this->userRepository->findByPhone($data['phone']);
        
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return null;
        }

        // Update FCM token if provided
        if (isset($data['fcm_token']) && $data['fcm_token']) {
            $this->userRepository->updateFcmToken($user->id, $data['fcm_token']);
            $user->fcm_token = $data['fcm_token'];
        }

        $token = JWTAuth::fromUser($user);

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    public function forgotPassword(string $phone): bool
    {
        $user = $this->userRepository->findByPhone($phone);
        
        if (!$user) {
            return false;
        }

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = Carbon::now()->addMinutes(10);

        $this->userRepository->setOtp($user->id, $otp, $expiresAt);

        // Here you would send SMS with OTP
        // For now, we'll just log it
        \Log::info("OTP for {$phone}: {$otp}");

        return true;
    }

    public function verifyOtp(array $data): ?User
    {
        $user = $this->userRepository->findByPhone($data['phone']);
        
        if (!$user || 
            $user->otp !== $data['otp'] || 
            !$user->otp_expires_at || 
            Carbon::now()->isAfter($user->otp_expires_at)) {
            return null;
        }

        $this->userRepository->clearOtp($user->id);

        // Send OTP verification success notification
        if ($user->fcm_token) {
            $this->notificationService->sendOtpVerificationNotification($user->fcm_token);
        }

        return $user;
    }

    public function getCurrentUser(): ?User
    {
        try {
            return JWTAuth::parseToken()->authenticate();
        } catch (\Exception $e) {
            return null;
        }
    }

    public function logout(): bool
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}