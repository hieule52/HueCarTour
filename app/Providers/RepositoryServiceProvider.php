<?php

namespace App\Providers;

use App\Models\Vehicle;
use App\Repositories\Contracts\VehicleRepositoryInterface;
use App\Repositories\Eloquent\VehicleRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VehicleRepositoryInterface::class, VehicleRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
