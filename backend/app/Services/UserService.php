<?php

namespace App\Services;

use App\Contracts\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserService 
{
    public function __construct(
        protected UserRepositoryInterface $repository
    ) { }

    public function register(array $data)
    {
        return $this->repository->create($data);
    }
    public function check(string $email, string $password)
    {
        $user = $this->repository->findUserByEmail($email);

         if (! $user || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        return $user;
    }
}
