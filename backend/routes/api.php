<?php

use App\Http\Controllers\Api\CategoriesController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::name('api.users.')->controller(UserController::class)->group(function() {
    Route::post('/login', 'login')->middleware('guest')->name('login');
    Route::post('/register', 'register')->middleware('guest')->name('register');    
    Route::get('/user', 'current')->middleware('auth:sanctum')->name('current');
});

Route::name('api.products.')->controller(ProductController::class)->group(function() {
    Route::prefix('/products')->group(function() {
        Route::get('/', 'index')->name('list');
        Route::get('/{id}', 'show')->name('show');
        Route::middleware('auth:sanctum')->group(function() {
            Route::post('/', 'store')->name('store');
            Route::patch('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
    });
});

Route::name('api.categories.')->controller(CategoriesController::class)->group(function() {
    Route::prefix('/categories')->group(function() {
        Route::get('/', 'index')->name('list');      
        Route::get('/{id}', 'show')->name('show');      
        Route::middleware('auth:sanctum')->group(function() {
            Route::post('/', 'store')->name('store');
            Route::patch('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
    });
});

Route::post('importar', function() {
    Artisan::call('db:seed', ['--class' => 'CategorySeeder']);
    Artisan::call('db:seed', ['--class' => 'ProductSeeder']);
    return response()->json(['message' => 'Importação concluída com sucesso.']);
})->middleware('auth:sanctum');