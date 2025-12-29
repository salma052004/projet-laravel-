<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
USE Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    

    public function register(): void
    {
        //
    }

    
    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
