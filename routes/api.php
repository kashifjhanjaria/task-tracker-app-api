<?php

use App\Http\Controllers\Api\ApiCategoryController;
use App\Http\Controllers\Api\ApiTaskController;
use App\Http\Controllers\Api\ApiUserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::middleware('verify.token')->group(function () {
    Route::apiResource('task', ApiTaskController::class);
    Route::apiResource('category', ApiCategoryController::class);
    Route::apiResource('user', ApiUserController::class);
});

