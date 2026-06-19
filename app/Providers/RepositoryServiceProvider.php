<?php

namespace App\Providers;

use App\Repositories\Contracts\RepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Bind the generic repository contract. Concrete repositories are resolved
     * directly by the container via constructor injection (model auto-resolves),
     * so no explicit per-model binding is required here.
     */
    public function register(): void
    {
        // The interface is bound to the base implementation for typed injection
        // wherever a generic repository is acceptable.
        $this->app->bind(RepositoryInterface::class, function ($app) {
            return $app->make(\App\Repositories\ProductRepository::class);
        });
    }

    public function boot(): void
    {
        //
    }
}
