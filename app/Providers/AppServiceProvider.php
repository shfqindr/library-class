<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    URL::forceRootUrl(config('app.url')); 

    Paginator::currentPathResolver(function () {
        return url('/' . request()->path()); 
    });

    }
}