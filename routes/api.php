<?php

use App\Http\Controllers\Api\ProductsController;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/Products', [ProductsController::class, 'index']);
Route::get('/Products/{id}', [ProductsController::class, 'index']);
Route::post('/Products', [ProductsController::class, 'store']);
Route::patch('/products/{id}', [ProductsController::class, 'update']);
Route::delete('/products/{id}', [ProductsController::class, 'destroy']);



