<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UserApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_authenticate_user(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user, ['*']);

        $response = $this->get("/api/user");

        $response->assertOk()
            ->assertJsonStructure([
                'id',
                'name',
                'email'
            ]);
    }

    public function test_failed_to_get_user_without_token(): void
    {
        $response = $this->getJson("/api/user");

        $response->assertUnauthorized();
    }

    public function test_successful_login(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson("/api/login", [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'data' => ['id', 'name', 'email', 'token']
            ]);
    }

    public function test_failed_login(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson("/api/login", [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertUnprocessable();
    }

    public function test_register(): void
    {
        $response = $this->postJson("/api/register", [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => '80d*M)#m03d92',
            'password_confirmation' => '80d*M)#m03d92'
        ]);

        $response->assertCreated()
            ->assertJsonStructure([
                'data' => ['id', 'name', 'email', 'token']
            ]);
    }
    public function test_failed_to_register_weak_password(): void
    {
        $response = $this->postJson("/api/register", [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'Pass@1234',
            'password_confirmation' => 'Pass@1234'
        ]);

        $response->assertUnprocessable();
    }

    public function test_failed_to_register_with_user_with_same_email(): void
    {
        User::factory()->create(['email' => 'test@example.com']);

        $response = $this->postJson("/api/register", [
            'name' => 'Another User',
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }
}
