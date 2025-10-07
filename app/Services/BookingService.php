<?php

namespace App\Services;

use App\Repositories\BookingRepository;
use App\Repositories\ServiceRepository;
use App\Services\NotificationService;
use Illuminate\Database\Eloquent\Collection;
use Tymon\JWTAuth\Facades\JWTAuth;

class BookingService
{
    private BookingRepository $bookingRepository;
    private ServiceRepository $serviceRepository;
    private NotificationService $notificationService;

    public function __construct(
        BookingRepository $bookingRepository,
        ServiceRepository $serviceRepository,
        NotificationService $notificationService
    ) {
        $this->bookingRepository = $bookingRepository;
        $this->serviceRepository = $serviceRepository;
        $this->notificationService = $notificationService;
    }

    public function getUserBookings(): Collection
    {
        $user = JWTAuth::parseToken()->authenticate();
        return $this->bookingRepository->getUserBookings($user->id);
    }

    public function createBooking(array $data): ?\App\Models\Booking
    {
        $user = JWTAuth::parseToken()->authenticate();
        $data['user_id'] = $user->id;

        $booking = $this->bookingRepository->create($data);
        
        if ($booking) {
            $service = $this->serviceRepository->find($data['service_id']);
            
            // Send booking confirmation notification
            if ($user->fcm_token && $service) {
                $this->notificationService->sendBookingNotification($user->fcm_token, $service->title);
            }
        }

        return $booking;
    }
}