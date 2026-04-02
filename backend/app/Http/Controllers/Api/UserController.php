<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserLoginRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Http\Resources\UserRegisterOrLoginResource;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function __construct(
        protected UserService $service
    ) {}

    public function current(Request $request) {
        return $request->user();
    }
    public function register(UserRegisterRequest $request)
    {
        $user = $this->service->register($request->validated());

        return new UserRegisterOrLoginResource($user);
    }
    public function login(UserLoginRequest $request)
    {
        $data = $request->validated();

        $user = $this->service->check($data['email'], $data['password']);

        return new UserRegisterOrLoginResource($user);
    }
}
