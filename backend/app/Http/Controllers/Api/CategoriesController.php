<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryCollection;
use App\Http\Resources\CategoryResource;
use App\Models\Services\CategoriesService;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    public function __construct(
        protected CategoryService $service
    ) { }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = $this->service->getList();

        return new CategoryCollection($categories);
    }

    public function show(int $id)
    {   
        $category = $this->service->getOne($id);

        return new CategoryResource($category);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {   
        $category = $this->service->create($request->validated());

        return new CategoryResource($category);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, int $id)
    {
        $this->service->update($id, $request->validated());

        return response()->json(['message' => 'Category updated']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->service->delete($id);

        return response()->json(['message' => 'Category deleted']);
    }
}
