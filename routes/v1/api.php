<?php

use App\Http\Controllers\DishController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - v1
|--------------------------------------------------------------------------
*/

Route::post('/login', [MemberController::class, 'login']);

Route::middleware(['auth:sanctum', 'admin'])->group(function () {

    Route::post('/dishes/store', [DishController::class, 'store']);
    Route::get('/dishes/{dish}/show', [DishController::class, 'show']);
    Route::put('/dishes/{dish}/update', [DishController::class, 'update']);
    Route::delete('/dishes/{dish}/destroy', [DishController::class, 'destroy']);

    Route::post('/members/store', [MemberController::class, 'store']);
    Route::get('/members/{member}/show', [MemberController::class, 'show']);
    Route::put('/members/{member}/update', [MemberController::class, 'update']);
    Route::delete('/members/{member}/destroy', [MemberController::class, 'destroy']);

    Route::post('/orders/store', [OrderController::class, 'store']);
    Route::get('/orders/{order}/show', [OrderController::class, 'show']);
    Route::match(['put', 'patch', 'post'], '/orders/{order}/update', [OrderController::class, 'update']);
    Route::delete('/orders/{order}/destroy', [OrderController::class, 'destroy']);
});
