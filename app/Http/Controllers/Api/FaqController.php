<?php

namespace App\Http\Controllers\Api;

use App\Services\FaqService;
use Illuminate\Http\JsonResponse;

class FaqController extends BaseController
{
    private FaqService $faqService;

    public function __construct(FaqService $faqService)
    {
        $this->faqService = $faqService;
    }

    public function index(): JsonResponse
    {
        try {
            $faqs = $this->faqService->getAllFaqs();
            
            return $this->successResponse($faqs, 'FAQs retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get FAQs: ' . $e->getMessage(), 500);
        }
    }
}