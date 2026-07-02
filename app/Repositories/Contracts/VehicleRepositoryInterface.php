<?php

namespace App\Repositories\Contracts;

interface VehicleRepositoryInterface extends BaseRepositoryInterface
{
    public function getActiveByCategory(int $categoryId): \Illuminate\Database\Eloquent\Collection;
    public function getFeatured(int $limit = 4): \Illuminate\Database\Eloquent\Collection;
    public function getAllWithCategory(): \Illuminate\Database\Eloquent\Collection;
}
