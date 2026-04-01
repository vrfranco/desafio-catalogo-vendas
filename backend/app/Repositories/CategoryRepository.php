<?php

namespace App\Repositories;

use App\Contracts\Repositories\CategoryRepositoryInterface;
use App\Models\Category;

class CategoryRepository implements CategoryRepositoryInterface
{    
    public function getAll()
    {
        return Category::all();
    }
    public function findById(int $id)
    {
        return Category::findOrFail($id);
    }
    public function create(array $data)
    {
        return Category::create($data);
    }
    public function update(int $id, array $data)
    {
        throw new \Exception('Not implemented');
    }
    public function delete(int $id): bool
    {
        throw new \Exception('Not implemented');
    }
}
