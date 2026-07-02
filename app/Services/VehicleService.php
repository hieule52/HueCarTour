<?php

namespace App\Services;

use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Repositories\Contracts\VehicleRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class VehicleService
{
    public function __construct(
        private readonly VehicleRepositoryInterface $vehicleRepository
    ) {}

    public function getAllCategories(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('vehicle_categories_active', 3600, fn() =>
            VehicleCategory::active()->with(['vehicles' => fn($q) => $q->active()])->get()
        );
    }

    public function getFeaturedVehicles(int $limit = 4): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember("vehicles_featured_{$limit}", 3600, fn() =>
            $this->vehicleRepository->getFeatured($limit)
        );
    }

    public function getAllActive(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('vehicles_all_active', 3600, fn() =>
            $this->vehicleRepository->getAllWithCategory()
        );
    }

    public function findBySlug(string $slug): ?Vehicle
    {
        return Cache::remember("vehicle_{$slug}", 3600, fn() =>
            $this->vehicleRepository->findBySlug($slug)
        );
    }

    public function clearCache(): void
    {
        Cache::forget('vehicle_categories_active');
        Cache::forget('vehicles_all_active');
        Cache::forget('vehicles_featured_4');
    }
}
