<?php

namespace App\Contracts\Repositories;

use App\Models\Category;

interface CategoryServiceInterface
{
    public function getList(): ?array;
    public function getOne(int $id): ?Category;
    public function create(array $data): ?Category;

}