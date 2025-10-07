<?php

namespace App\Http\Controllers\Api;

use App\Services\BookingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends BaseController
{
    private BookingService $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
        $this->middleware('auth:api');
    }

    public function index(): JsonResponse
    {
        try {
            $bookings = $this->bookingService->getUserBookings();
            
            return $this->successResponse($bookings, 'Bookings retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get bookings: ' . $e->getMessage(), 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'service_id' => 'required|exists:services,id',
                'date' => 'required|date|after_or_equal:today',
                'time' => 'required|date_format:H:i',
                'address' => 'required|string',
                'description' => 'nullable|string',
            ]);

            $booking = $this->bookingService->createBooking($request->all());
            
            return $this->successResponse($booking, 'Booking created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create booking: ' . $e->getMessage(), 500);
        }
    }
}