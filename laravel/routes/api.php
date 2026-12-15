<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExhibitController;
use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\HallController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\VisitorController;
use Illuminate\Support\Facades\Route;

// Lab 2 demo routes
Route::get('/products', [ProductController::class, 'getProducts']);
Route::get('/products/{id}', [ProductController::class, 'getProductItem']);
Route::post('/products', [ProductController::class, 'createProduct']);
Route::put('/products/{id}', [ProductController::class, 'updateProduct']);
Route::patch('/products/{id}', [ProductController::class, 'updateProduct']);
Route::delete('/products/{id}', [ProductController::class, 'deleteProduct']);

// JWT Authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Client, Manager, Admin: profile, read all tables, create tickets
Route::middleware('role:Client,Manager,Admin')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/halls', [HallController::class, 'index']);
    Route::get('/halls/{id}', [HallController::class, 'show']);

    Route::get('/exhibitions', [ExhibitionController::class, 'index']);
    Route::get('/exhibitions/{id}', [ExhibitionController::class, 'show']);

    Route::get('/exhibits', [ExhibitController::class, 'index']);
    Route::get('/exhibits/{id}', [ExhibitController::class, 'show']);

    Route::get('/visitors', [VisitorController::class, 'index']);
    Route::get('/visitors/{id}', [VisitorController::class, 'show']);

    Route::get('/tickets', [TicketController::class, 'index']);
    Route::get('/tickets/{id}', [TicketController::class, 'show']);
    Route::post('/tickets', [TicketController::class, 'store']);
});

// Manager, Admin: create and update museum entities
Route::middleware('role:Manager,Admin')->group(function () {
    Route::post('/halls', [HallController::class, 'store']);
    Route::put('/halls/{id}', [HallController::class, 'update']);
    Route::patch('/halls/{id}', [HallController::class, 'update']);

    Route::post('/exhibitions', [ExhibitionController::class, 'store']);
    Route::put('/exhibitions/{id}', [ExhibitionController::class, 'update']);
    Route::patch('/exhibitions/{id}', [ExhibitionController::class, 'update']);

    Route::post('/exhibits', [ExhibitController::class, 'store']);
    Route::put('/exhibits/{id}', [ExhibitController::class, 'update']);
    Route::patch('/exhibits/{id}', [ExhibitController::class, 'update']);

    Route::post('/visitors', [VisitorController::class, 'store']);
    Route::put('/visitors/{id}', [VisitorController::class, 'update']);
    Route::patch('/visitors/{id}', [VisitorController::class, 'update']);

    Route::put('/tickets/{id}', [TicketController::class, 'update']);
    Route::patch('/tickets/{id}', [TicketController::class, 'update']);
});

// Admin only: delete museum entities
Route::middleware('role:Admin')->group(function () {
    Route::delete('/halls/{id}', [HallController::class, 'destroy']);
    Route::delete('/exhibitions/{id}', [ExhibitionController::class, 'destroy']);
    Route::delete('/exhibits/{id}', [ExhibitController::class, 'destroy']);
    Route::delete('/visitors/{id}', [VisitorController::class, 'destroy']);
    Route::delete('/tickets/{id}', [TicketController::class, 'destroy']);
});
