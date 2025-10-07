<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends BaseRepository
{
    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    public function findByPhone(string $phone): ?User
    {
        return $this->findBy('phone', $phone);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->findBy('email', $email);
    }

    public function updateFcmToken(int $userId, ?string $fcmToken): bool
    {
        return $this->update($userId, ['fcm_token' => $fcmToken]);
    }

    public function setOtp(int $userId, string $otp, \Carbon\Carbon $expiresAt): bool
    {
        return $this->update($userId, [
            'otp' => $otp,
            'otp_expires_at' => $expiresAt
        ]);
    }

    public function clearOtp(int $userId): bool
    {
        return $this->update($userId, [
            'otp' => null,
            'otp_expires_at' => null
        ]);
    }
}