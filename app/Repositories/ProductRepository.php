<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductRepository extends BaseRepository
{
    public function __construct(Product $model)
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
