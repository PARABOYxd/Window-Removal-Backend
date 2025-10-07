<?php

namespace App\Services;

use App\Repositories\ContactRepository;
use App\Models\Contact;

class ContactService
{
    private ContactRepository $contactRepository;

    public function __construct(ContactRepository $contactRepository)
    {
        $this->contactRepository = $contactRepository;
    }

    public function submitContact(array $data): Contact
    {
        return $this->contactRepository->create($data);
    }
}