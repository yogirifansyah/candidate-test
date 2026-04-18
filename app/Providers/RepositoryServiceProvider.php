<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\SupplierRepositoryInterface;
use App\Interfaces\LayupRepositoryInterface;
use App\Interfaces\LayerRepositoryInterface;
use App\Repositories\SupplierRepository;
use App\Repositories\LayupRepository;
use App\Repositories\LayerRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SupplierRepositoryInterface::class, SupplierRepository::class);
        $this->app->bind(LayupRepositoryInterface::class, LayupRepository::class);
        $this->app->bind(LayerRepositoryInterface::class, LayerRepository::class);
    }

    public function boot(): void
    {
        //
    }
}