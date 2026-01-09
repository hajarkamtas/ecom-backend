<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
use App\Models\Category;
use App\Http\Controllers\AuthApi;
use App\Http\Controllers\UserController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/categories', function () {
    return [
        'categories' => Category::all()
    ];
});
//routes/api.php
// Public routes
Route::post('/login', [AuthApi::class, 'login']);
// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('/apiProducts', ApiController::class);

Route::get('/profile', [UserController::class,
'profile']);
Route::post('/logout', [AuthApi::class, 'logout']);

});