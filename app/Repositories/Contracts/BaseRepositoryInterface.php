<?php

namespace App\Repositories\Contracts;

interface BaseRepositoryInterface
{
    public function all(array $with = []): \Illuminate\Database\Eloquent\Collection;
    public function find(int $id): ?\Illuminate\Database\Eloquent\Model;
    public function findBySlug(string $slug): ?\Illuminate\Database\Eloquent\Model;
    public function create(array $data): \Illuminate\Database\Eloquent\Model;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function paginate(int $perPage = 15): \Illuminate\Pagination\LengthAwarePaginator;
}
