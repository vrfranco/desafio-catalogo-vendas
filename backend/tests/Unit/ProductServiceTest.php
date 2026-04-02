<?php

namespace Tests\Unit;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Services\ProductService;
use Mockery;
use PHPUnit\Framework\TestCase;

class ProductServiceTest extends TestCase
{
    public function test_get_one_product(): void
    {
        $mock = Mockery::mock(ProductRepositoryInterface::class);

        $mock->shouldReceive('findById')
            ->once()
            ->with(1)
            ->andReturn((object)['id' => 1, 'name' => 'Product Test']);

        $service = new ProductService($mock);
        $result = $service->getOne(1);

        $this->assertEquals(1, $result->id);
    }

    public function test_search_products(): void
    {
        $mock = Mockery::mock(ProductRepositoryInterface::class);

        $mock->shouldReceive('search')
            ->once()
            ->with('asc', 'Test', null, 15)
            ->andReturn((object)['data' => [(object)['id' => 1, 'name' => 'Product Test']]]);

        $service = new ProductService($mock);
        $result = $service->search('asc', 'Test', null, 15);

        $this->assertNotEmpty($result->data);
    }

    public function test_search_products_filtered_by_category(): void
    {
        $mock = Mockery::mock(ProductRepositoryInterface::class);

        $mock->shouldReceive('search')
            ->once()
            ->with('asc', null, 2, 15)
            ->andReturn((object)['data' => [(object)['id' => 1, 'name' => 'Product Test', 'category_id' => 2]]]);

        $service = new ProductService($mock);
        $result = $service->search('asc', null, 2, 15);

        $this->assertEquals(2, $result->data[0]->category_id);
    }

    public function test_create_a_product(): void
    {
        $mock = Mockery::mock(ProductRepositoryInterface::class);

        $data = ['name' => 'Product Test', 'description' => 'Desc', 'price' => 9.99, 'image_url' => null, 'category_id' => 1];

        $mock->shouldReceive('create')
            ->once()
            ->with($data)
            ->andReturn((object)array_merge(['id' => 1], $data));

        $service = new ProductService($mock);
        $result = $service->create($data);

        $this->assertEquals('Product Test', $result->name);
        $this->assertEquals(9.99, $result->price);
    }

    public function test_update_a_product(): void
    {
        $mock = Mockery::mock(ProductRepositoryInterface::class);

        $mock->shouldReceive('update')
            ->once()
            ->with(1, ['name' => 'Updated'])
            ->andReturn(true);

        $service = new ProductService($mock);
        $result = $service->update(1, ['name' => 'Updated']);

        $this->assertTrue($result);
    }

    public function test_delete_a_product(): void
    {
        $mock = Mockery::mock(ProductRepositoryInterface::class);

        $mock->shouldReceive('delete')
            ->once()
            ->with(1)
            ->andReturn(true);

        $service = new ProductService($mock);
        $result = $service->delete(1);

        $this->assertTrue($result);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
