<?php

use App\Http\Controllers\Api\CategoriesController;
use App\Http\Controllers\Api\ProductsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/login', function (Request $request) {
});

Route::post('/register', function (Request $request) {
});

Route::get('/user', function (Request $request) {
    
    return $request->user();

})->middleware('auth:sanctum');

Route::controller(CategoriesController::class)->group(function() {
    Route::prefix('/categories')->group(function() {
        Route::get('/', 'index');    
        Route::post('/', 'create')->middleware('auth:sanctum');
        Route::patch('/', 'update')->middleware('auth:sanctum');
        Route::delete('/', 'delete')->middleware('auth:sanctum');
    });
});