<?php

namespace App\Services;

use App\Contracts\Repositories\CategoryRepositoryInterface;

class CategoryService 
{
    public function __construct(
        protected CategoryRepositoryInterface $repository
    ) { }

    public function getList()
    {
        return $this->repository->getAll();
    }
    public function getOne(int $id)
    {
        return $this->repository->findById($id);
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
