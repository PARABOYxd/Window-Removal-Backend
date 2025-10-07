<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    private $messaging;

    public function __construct()
    {
        if ($this->isFirebaseConfigured()) {
            $firebase = (new Factory)
                ->withServiceAccount([
                    'type' => config('services.firebase.type'),
                    'project_id' => config('services.firebase.project_id'),
                    'private_key_id' => config('services.firebase.private_key_id'),
                    'private_key' => str_replace('\\n', "\n", config('services.firebase.private_key')),
                    'client_email' => config('services.firebase.client_email'),
                    'client_id' => config('services.firebase.client_id'),
                    'auth_uri' => 'https://accounts.google.com/o/oauth2/auth',
                    'token_uri' => 'https://oauth2.googleapis.com/token',
                    'auth_provider_x509_cert_url' => 'https://www.googleapis.com/oauth2/v1/certs',
                    'client_x509_cert_url' => config('services.firebase.client_cert_url'),
                ]);

            $this->messaging = $firebase->createMessaging();
        }
    }

    private function isFirebaseConfigured(): bool
    {
        return config('services.firebase.project_id') && 
               config('services.firebase.private_key') && 
               config('services.firebase.client_email');
    }

    public function sendNotification(string $fcmToken, string $title, string $body, array $data = []): bool
    {
        if (!$this->messaging || !$fcmToken) {
            Log::info('FCM not configured or token missing');
            return false;
        }

        try {
            $notification = Notification::create($title, $body);
            $message = CloudMessage::withTarget('token', $fcmToken)
                ->withNotification($notification)
                ->withData($data);

            $this->messaging->send($message);
            
            Log::info('FCM notification sent successfully', [
                'token' => $fcmToken,
                'title' => $title,
                'body' => $body
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('FCM notification failed', [
                'error' => $e->getMessage(),
                'token' => $fcmToken,
                'title' => $title
            ]);
            
            return false;
        }
    }

    public function sendWelcomeNotification(string $fcmToken, string $userName): bool
    {
        return $this->sendNotification(
            $fcmToken,
            'Welcome!',
            "Welcome to our app, {$userName}! We're excited to have you on board.",
            ['type' => 'welcome']
        );
    }

    public function sendBookingNotification(string $fcmToken, string $serviceName): bool
    {
        return $this->sendNotification(
            $fcmToken,
            'Booking Confirmed',
            "Your booking for {$serviceName} has been confirmed. We'll contact you soon.",
            ['type' => 'booking']
        );
    }

    public function sendOtpVerificationNotification(string $fcmToken): bool
    {
        return $this->sendNotification(
            $fcmToken,
            'OTP Verified',
            'Your OTP has been verified successfully.',
            ['type' => 'otp_verified']
        );
    }
}