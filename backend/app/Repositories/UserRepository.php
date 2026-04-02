<?php

namespace App\Repositories;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Models\Category;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    public function create(array $data): ?User
    {
        return User::create($data);
    }
    public function findUserByEmail(string $email): ?User
    {
        return User::where('email', $email)->firstOrFail();
    }
}
