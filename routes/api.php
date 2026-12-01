<?php

use App\Http\Controllers\Api\EventApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public Event Listing & Detail APIs
Route::get('/events', [EventApiController::class, 'index']);
Route::get('/events/categories', [EventApiController::class, 'categories']);
Route::get('/events/{token}', [EventApiController::class, 'show']);
