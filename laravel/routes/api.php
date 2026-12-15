<?php

use App\Http\Controllers\ExhibitController;
use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\HallController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\VisitorController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'getProducts']);
Route::get('/products/{id}', [ProductController::class, 'getProductItem']);
Route::post('/products', [ProductController::class, 'createProduct']);
Route::put('/products/{id}', [ProductController::class, 'updateProduct']);
Route::patch('/products/{id}', [ProductController::class, 'updateProduct']);
Route::delete('/products/{id}', [ProductController::class, 'deleteProduct']);

Route::apiResource('halls', HallController::class);
Route::apiResource('exhibitions', ExhibitionController::class);
Route::apiResource('exhibits', ExhibitController::class);
Route::apiResource('visitors', VisitorController::class);
Route::apiResource('tickets', TicketController::class);
