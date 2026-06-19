<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Bootstrap 5 pagination markup across all paginated lists.
        Paginator::useBootstrapFive();

        // Avoid index length errors on older MySQL/MariaDB versions.
        Schema::defaultStringLength(191);
    }
}
