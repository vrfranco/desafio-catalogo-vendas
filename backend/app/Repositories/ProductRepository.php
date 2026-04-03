<?php

namespace App\Repositories;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Models\Product;

class ProductRepository implements ProductRepositoryInterface
{
    public function findById(int $id): ?Product
    {
        return Product::findOrFail($id);
    }

    public function search(string $order = 'asc', ?string $search = null, ?int $categoryId = null, int $perPage = 15)
    {
        return Product::query()
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%"))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->orderBy('created_at', $order)
            ->paginate($perPage);
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function update(int $id, array $data): bool
    {
        return Product::findOrFail($id)->updateOrFail($data);
    }

    public function delete(int $id): bool
    {
        return Product::destroy($id);
    }
}
