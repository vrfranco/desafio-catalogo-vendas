<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    // index

    public function test_list_products_returns_paginated_data(): void
    {
        Product::factory()->count(3)->create();

        $response = $this->getJson('/api/products');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'name', 'description', 'price', 'image_url', 'category_id']],
                'meta' => ['total', 'per_page', 'current_page', 'last_page'],
            ]);
    }

    public function test_list_products_filtered_by_search(): void
    {
        Product::factory()->create(['name' => 'Unique Widget']);
        Product::factory()->create(['name' => 'Other Product']);

        $response = $this->getJson('/api/products?search=Unique');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Unique Widget');
    }

    public function test_list_products_filtered_by_category(): void
    {
        $category = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id]);
        Product::factory()->create(['category_id' => null]);

        $response = $this->getJson("/api/products?category={$category->id}");

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.category_id', $category->id);
    }

    // show

    public function test_show_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertOk()
            ->assertJsonStructure([
                'data' => ['id', 'name', 'description', 'price', 'image_url', 'category_id'],
            ]);
    }

    public function test_show_product_not_found(): void
    {
        $response = $this->getJson('/api/products/9999');

        $response->assertNotFound();
    }

    // store

    public function test_store_product(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $payload = [
            'name'        => 'New Product',
            'description' => 'A description',
            'price'       => 19.99,
            'image_url'   => null,
            'category_id' => null,
        ];

        $response = $this->postJson('/api/products', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'New Product')
            ->assertJsonPath('data.price', 19.99);

        $this->assertDatabaseHas('products', ['name' => 'New Product']);
    }

    public function test_store_product_requires_auth(): void
    {
        $response = $this->postJson('/api/products', [
            'name'  => 'Product',
            'price' => 9.99,
        ]);

        $response->assertUnauthorized();
    }

    public function test_store_product_validates_required_fields(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/products', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'price']);
    }

    // update

    public function test_update_product(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $product = Product::factory()->create();

        $response = $this->patchJson("/api/products/{$product->id}", [
            'name'  => 'Updated Name',
            'price' => 29.99,
        ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Product updated');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Updated Name']);
    }

    public function test_update_product_requires_auth(): void
    {
        $product = Product::factory()->create();

        $response = $this->patchJson("/api/products/{$product->id}", ['name' => 'X', 'price' => 1]);

        $response->assertUnauthorized();
    }

    // destroy

    public function test_destroy_product(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $product = Product::factory()->create();

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertOk()
            ->assertJsonPath('message', 'Product deleted');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_destroy_product_requires_auth(): void
    {
        $product = Product::factory()->create();

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertUnauthorized();
    }
}
