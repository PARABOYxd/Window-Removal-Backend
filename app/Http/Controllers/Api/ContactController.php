<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ContactRequest;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;

class ContactController extends BaseController
{
    private ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    public function store(ContactRequest $request): JsonResponse
    {
        try {
            $contact = $this->contactService->submitContact($request->validated());
            
            return $this->successResponse($contact, 'Contact form submitted successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to submit contact form: ' . $e->getMessage(), 500);
        }
    }
}