<?php

namespace App\Repositories;

use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SupplierRepository extends BaseRepository
{
    public function __construct(Supplier $model)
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
