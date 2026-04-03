<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductCollection;
use App\Http\Resources\ProductCompleteResource;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $service
    ) { }

    public function index(Request $request)
    {
        $products = $this->service->search(
            order:      $request->query('order', 'asc'),
            search:     $request->query('search'),
            categoryId: $request->query('category') ? (int) $request->query('category') : null,
            perPage:    (int) $request->query('per_page', 15),
        );

        return new ProductCollection($products);
    }

    public function show(int $id)
    {
        $product = $this->service->getOne($id);

        return new ProductCompleteResource($product);
    }

    public function store(ProductRequest $request)
    {
        $product = $this->service->create($request->validated());

        return new ProductResource($product);
    }

    public function update(ProductRequest $request, int $id)
    {
        $this->service->update($id, $request->validated());

        return response()->json(['message' => 'Product updated']);
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return response()->json(['message' => 'Product deleted']);
    }
}
