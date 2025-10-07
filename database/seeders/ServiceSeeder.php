<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'House Cleaning',
                'description' => 'Professional house cleaning service for your home',
                'price' => 150.00,
                'duration' => '2-3 hours',
                'image' => 'https://images.pexels.com/photos/4107123/pexels-photo-4107123.jpeg',
                'features' => ['Deep cleaning', 'Bathroom cleaning', 'Kitchen cleaning', 'Vacuum cleaning'],
                'popular' => true,
            ],
            [
                'title' => 'Office Cleaning',
                'description' => 'Complete office cleaning and maintenance service',
                'price' => 250.00,
                'duration' => '3-4 hours',
                'image' => 'https://images.pexels.com/photos/4099355/pexels-photo-4099355.jpeg',
                'features' => ['Desk cleaning', 'Floor mopping', 'Trash removal', 'Sanitization'],
                'popular' => false,
            ],
            [
                'title' => 'Carpet Cleaning',
                'description' => 'Professional carpet and upholstery cleaning',
                'price' => 120.00,
                'duration' => '1-2 hours',
                'image' => 'https://images.pexels.com/photos/4107120/pexels-photo-4107120.jpeg',
                'features' => ['Steam cleaning', 'Stain removal', 'Deodorizing', 'Fabric protection'],
                'popular' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}