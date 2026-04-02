<?php

namespace App\Services;

use App\Contracts\Repositories\ProductRepositoryInterface;

class ProductService
{
    public function __construct(
        protected ProductRepositoryInterface $repository
    ) { }

    public function getOne(int $id)
    {
        return $this->repository->findById($id);
    }

    public function search(string $order = 'asc', ?string $search = null, ?int $categoryId = null, int $perPage = 15)
    {
        return $this->repository->search($order, $search, $categoryId, $perPage);
    }

    public function create(array $data)
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->repository->delete($id);
    }
}
