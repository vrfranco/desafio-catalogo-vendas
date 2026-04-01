<?php

namespace Tests\Unit;

use App\Contracts\Repositories\CategoryRepositoryInterface;
use App\Services\CategoryService;
use Mockery;
use PHPUnit\Framework\TestCase;

class CategoryServiceTest extends TestCase
{
    public function test_create_a_category(): void
    {
        $mock = Mockery::mock(CategoryRepositoryInterface::class);

        $mock->shouldReceive('create')
            ->once()
            ->andReturn((object)['id' => 1, 'name' => 'Test']);

        $service = new CategoryService($mock);

        $result = $service->create(['name' => 'Test']);

        $this->assertEquals('Test', $result->name);
    }

    public function test_get_a_category(): void 
    {
        $mock = Mockery::mock(CategoryRepositoryInterface::class);

        $id = 1;

        $mock->shouldReceive('findById')
            ->once()
            ->andReturn((object)['id' => $id, 'name' => 'Test']);

        $service = new CategoryService($mock);

        $result = $service->getOne($id);

        $this->assertEquals($id, $result->id);

    }

    public function test_delete_a_category(): void 
    {

    }

    public function test_update_a_category(): void
    {

    }
}
