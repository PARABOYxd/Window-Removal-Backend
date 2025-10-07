<?php

namespace App\Http\Controllers\Api;

use App\Services\ServiceService;
use Illuminate\Http\JsonResponse;

class ServiceController extends BaseController
{
    private ServiceService $serviceService;

    public function __construct(ServiceService $serviceService)
    {
        $this->serviceService = $serviceService;
    }

    public function index(): JsonResponse
    {
        try {
            $services = $this->serviceService->getAllServices();
            
            return $this->successResponse($services, 'Services retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get services: ' . $e->getMessage(), 500);
        }
    }
}