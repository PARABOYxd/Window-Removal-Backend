<?php

namespace App\Repositories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;

class ServiceRepository extends BaseRepository
{
    public function __construct(Service $service)
    {
        parent::__construct($service);
    }

    public function getAllServices(): Collection
    {
        return $this->model->orderBy('popular', 'desc')->orderBy('id', 'desc')->get();
    }
}