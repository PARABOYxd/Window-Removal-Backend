<?php

namespace App\Repositories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Collection;

class FaqRepository extends BaseRepository
{
    public function __construct(Faq $faq)
    {
        parent::__construct($faq);
    }

    public function getAllFaqs(): Collection
    {
        return $this->model->orderBy('id')->get();
    }
}