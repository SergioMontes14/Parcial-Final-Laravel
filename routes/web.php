<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Web\CategoryController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');


    Route::resource('categories', CategoryController::class);

    Route::resource('products', \App\Http\Controllers\Web\ProductController::class);
});


Route::prefix('api')->group(function () {
    Route::apiResource('products', \App\Http\Controllers\ProductController::class);
    Route::apiResource('categories', \App\Http\Controllers\CategoryController::class);
    Route::get('/categories/active/with-products', [\App\Http\Controllers\CategoryController::class, 'activeWithProducts']);
});