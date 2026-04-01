<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;

use App\Models\Category;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CategoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_all_categories(): void
    {
        Category::factory()->count(3)->create();

        $response = $this->get('/api/categories');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data',
                'meta'
            ]);
        
    }
    public function test_show_one_category(): void
    {
        $category = Category::factory()->create();

        $response = $this->get("/api/categories/{$category->id}");

        $response->assertOk();
    }
    public function test_create_a_category_with_token(): void
    {
        Sanctum::actingAs(
            User::factory()->create(),
            ['*']
        );

        $category = Category::factory()->make();        

        $response = $this->post("/api/categories", $category->toArray());

        $response->assertCreated();
    }
    public function test_delete_a_category_with_token(): void
    {
        Sanctum::actingAs(
            User::factory()->create(),
            ['*']
        );

        $category = Category::factory()->create();        

        $response = $this->delete("/api/categories/{$category->id}");

        $response->assertStatus(200);
    }
    public function test_update_a_category_with_token(): void
    {
        Sanctum::actingAs(
            User::factory()->create(),
            ['*']
        );

        $category = Category::factory()->create();

        $newCategory = Category::factory()->make();

        $response = $this->patch("/api/categories/{$category->id}", [
            'name' => $newCategory->name
        ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Category updated']);

        $changedCategory = Category::find($category->id);

        $this->assertEquals($newCategory->name, $changedCategory->name);
    }
}
