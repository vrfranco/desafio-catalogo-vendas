<?php

namespace App\Contracts\Repositories;

interface ProductRepositoryInterface
{
    public function findById(int $id);
    public function search(string $order = 'asc', ?string $search = null, ?int $categoryId = null, int $perPage = 15);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id): bool;
}
