<?php

namespace App\Services;

use App\Repositories\SettingRepository;

class SettingService
{
    private SettingRepository $settingRepository;

    public function __construct(SettingRepository $settingRepository)
    {
        $this->settingRepository = $settingRepository;
    }

    public function getSettings(): array
    {
        $settings = $this->settingRepository->getSettings();
        
        return [
            'contact' => [
                'phone' => $settings->contact_phone,
                'email' => $settings->contact_email,
                'address' => $settings->contact_address,
            ],
            'whatsappNumber' => $settings->whatsapp_number,
        ];
    }
}