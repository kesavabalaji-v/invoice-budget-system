<?php

namespace App\Repositories;

use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CustomerRepository extends BaseRepository
{
    public function __construct(Customer $model)
    {
        parent::__construct($model);
    }

    public function search(?string $term, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->search($term)
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }
}
