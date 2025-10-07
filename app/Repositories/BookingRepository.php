<?php

namespace App\Repositories;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Collection;

class BookingRepository extends BaseRepository
{
    public function __construct(Booking $booking)
    {
        parent::__construct($booking);
    }

    public function getUserBookings(int $userId): Collection
    {
        return $this->model->with('service')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}