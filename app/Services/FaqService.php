<?php

namespace App\Services;

use App\Repositories\FaqRepository;
use Illuminate\Database\Eloquent\Collection;

class FaqService
{
    private FaqRepository $faqRepository;

    public function __construct(FaqRepository $faqRepository)
    {
        $this->faqRepository = $faqRepository;
    }

    public function getAllFaqs(): Collection
    {
        return $this->faqRepository->getAllFaqs();
    }
}