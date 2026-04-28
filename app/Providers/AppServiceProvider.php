<?php

namespace App\Providers;

use App\Domains\Receipt\Repositories\EloquentReceiptRepository;
use App\Domains\Receipt\Repositories\ReceiptRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ReceiptRepository::class, EloquentReceiptRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
