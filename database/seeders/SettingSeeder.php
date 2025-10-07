<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::create([
            'contact_phone' => '+1-234-567-8900',
            'contact_email' => 'info@cleaningservice.com',
            'contact_address' => '123 Main Street, City, State 12345',
            'whatsapp_number' => '+1-234-567-8900',
        ]);
    }
}