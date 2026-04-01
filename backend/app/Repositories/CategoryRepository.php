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
    public function findById(int $id): ?Category
    {
        return Category::findOrFail($id);
    }
    public function create(array $data): ?Category
    {
        return Category::create($data);
    }
    public function update(int $id, array $data): bool
    {
        return Category::find($id)->updateOrFail($data);
    }
    public function delete(int $id): bool
    {
        return Category::destroy($id);
    }
}
