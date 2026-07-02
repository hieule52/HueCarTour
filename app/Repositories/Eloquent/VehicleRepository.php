<?php

namespace App\Repositories\Eloquent;

use App\Models\Vehicle;
use App\Repositories\Contracts\VehicleRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class VehicleRepository extends BaseRepository implements VehicleRepositoryInterface
{
    public function __construct(Vehicle $model)
    {
        parent::__construct($model);
    }

    public function getActiveByCategory(int $categoryId): Collection
    {
        return $this->model
            ->with(['images', 'category'])
            ->where('vehicle_category_id', $categoryId)
            ->active()
            ->get();
    }

    public function getFeatured(int $limit = 4): Collection
    {
        return $this->model
            ->with(['images', 'category'])
            ->featured()
            ->limit($limit)
            ->get();
    }

    public function getAllWithCategory(): Collection
    {
        return $this->model
            ->with(['category', 'images'])
            ->active()
            ->get();
    }

    public function findBySlug(string $slug): ?Vehicle
    {
        return $this->model
            ->with(['images', 'category'])
            ->where('slug', $slug)
            ->first();
    }
}
