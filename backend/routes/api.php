<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderDetailController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Endpoint untuk mengambil data user (dengan middleware auth:sanctum)
Route::apiResource('user', UserController::class);

// API Resource Routes untuk Category
Route::apiResource('categories', CategoryController::class);

// API Resource Routes untuk Menu Item
Route::apiResource('menu-items', MenuItemController::class);

// API Resource Routes untuk Customer
Route::apiResource('customers', CustomerController::class);

// API Resource Routes untuk Order
Route::apiResource('orders', OrdersController::class);

// API Resource Routes untuk Order
Route::apiResource('order-details', OrderDetailController::class);
