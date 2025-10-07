<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'How do I book a service?',
                'answer' => 'You can book a service through our mobile app by selecting your desired service, choosing a date and time, and providing your address details.',
            ],
            [
                'question' => 'What payment methods do you accept?',
                'answer' => 'We accept all major credit cards, debit cards, and online payment methods. Payment is processed securely through our app.',
            ],
            [
                'question' => 'Can I reschedule my booking?',
                'answer' => 'Yes, you can reschedule your booking up to 24 hours before the scheduled time through the app or by contacting our customer service.',
            ],
            [
                'question' => 'Are your cleaners insured?',
                'answer' => 'Yes, all our cleaning professionals are fully insured and background checked for your peace of mind.',
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }
    }
}