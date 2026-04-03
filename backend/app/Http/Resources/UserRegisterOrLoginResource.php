<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class UserRegisterOrLoginResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'token' => $this->createToken('spa')->plainTextToken
        ];
    }
}
