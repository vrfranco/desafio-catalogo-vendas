<?php

namespace App\Contracts\Repositories;

use App\Models\User;

interface UserServiceInterface
{
    public function getList(): ?array;
    public function getOne(int $id): ?User;
    public function create(array $data): ?User;

}