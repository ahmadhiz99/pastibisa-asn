<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\ScoringService;
use App\Services\ExamSessionService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->singleton(ScoringService::class);
        $this->app->singleton(ExamSessionService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
