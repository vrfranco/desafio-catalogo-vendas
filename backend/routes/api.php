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

Route::name('api.categories')->controller(CategoriesController::class)->group(function() {
    Route::prefix('/categories')->name('.')->group(function() {
        Route::get('/', 'index')->name('list');      
        Route::get('/{id}', 'show')->name('show');      
        Route::middleware('auth:sanctum')->group(function() {
            Route::post('/', 'store')->name('store');
            Route::patch('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
    });
});