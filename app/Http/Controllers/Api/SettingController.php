<?php

namespace App\Http\Controllers\Api;

use App\Services\SettingService;
use Illuminate\Http\JsonResponse;

class SettingController extends BaseController
{
    private SettingService $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function index(): JsonResponse
    {
        try {
            $settings = $this->settingService->getSettings();
            
            return $this->successResponse($settings, 'Settings retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get settings: ' . $e->getMessage(), 500);
        }
    }
}