<?php

namespace App\Repositories;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserRepository implements UserRepositoryInterface
{
    public function create(array $data): ?User
    {
        return User::create($data);
    }
    public function findUserByEmail(string $email): ?User
    {
        $user = User::where('email', $email)->first();
        abort_if(!$user, 404, 'User not found');
        return $user;
    }
}
