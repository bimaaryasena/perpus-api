<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\BukuRepositoryInterface;
use App\Repositories\BukuRepository;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BukuRepositoryInterface::class, BukuRepository::class);
    }

    public function boot(): void
    {
        
    }
}
